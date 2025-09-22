<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\User;

class TwilioOtpController extends Controller
{
    protected function twilioCredentials()
    {
        // Support either TWILIO_ACCOUNT_SID or TWILIO_SID
        $sid = env('TWILIO_ACCOUNT_SID', env('TWILIO_SID'));
        $token = env('TWILIO_AUTH_TOKEN');
        $verifySid = env('TWILIO_VERIFY_SID'); // optional for Verify; may be null for SMS fallback
        if (!$sid || !$token) {
            $missing = [];
            if (!$sid) { $missing[] = 'TWILIO_ACCOUNT_SID (or TWILIO_SID)'; }
            if (!$token) { $missing[] = 'TWILIO_AUTH_TOKEN'; }
            abort(500, 'Twilio credentials are not configured: missing '.implode(', ', $missing));
        }
        return [$sid, $token, $verifySid];
    }

    // Send OTP to the user's phone using Twilio Verify
    public function send(Request $request)
    {
        $request->validate([
            'to' => ['required','string','max:20']
        ]);

        [$sid, $token, $verifySid] = $this->twilioCredentials();

        // If Verify service SID exists, use Verify API; else fall back to custom SMS code
        if ($verifySid) {
            try {
                $response = Http::asForm()
                    ->withBasicAuth($sid, $token)
                    ->post("https://verify.twilio.com/v2/Services/{$verifySid}/Verifications", [
                        'To' => $request->input('to'),
                        'Channel' => 'sms',
                    ]);

                if (!$response->successful()) {
                    Log::error('Twilio Verify send error', ['status' => $response->status(), 'body' => $response->body()]);
                    return response()->json(['success' => false, 'message' => 'Failed to send OTP via Verify'], 500);
                }

                // Store the phone in session to validate against when verifying
                Session::put('otp_target_phone', $request->input('to'));
                Session::put('otp_requested_at', now()->timestamp);
                Session::forget('otp_custom_code');

                return response()->json(['success' => true, 'message' => 'OTP sent']);
            } catch (\Throwable $e) {
                Log::error('Twilio Verify exception: '.$e->getMessage());
                return response()->json(['success' => false, 'message' => 'Error sending OTP via Verify'], 500);
            }
        } else {
            // Fallback to Programmable SMS with custom 6-digit code
            $from = env('TWILIO_NUMBER');
            if (!$from) {
                return response()->json(['success' => false, 'message' => 'Missing TWILIO_VERIFY_SID and TWILIO_NUMBER for SMS fallback'], 500);
            }
            $code = (string) random_int(100000, 999999);
            $to = $request->input('to');
            try {
                $response = Http::asForm()
                    ->withBasicAuth($sid, $token)
                    ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                        'To' => $to,
                        'From' => $from,
                        'Body' => "Your verification code is {$code}"
                    ]);

                if (!$response->successful()) {
                    Log::error('Twilio SMS send error', ['status' => $response->status(), 'body' => $response->body()]);
                    return response()->json(['success' => false, 'message' => 'Failed to send OTP via SMS'], 500);
                }

                // Store the code and phone in session for verification
                Session::put('otp_custom_code', $code);
                Session::put('otp_target_phone', $to);
                Session::put('otp_requested_at', now()->timestamp);
                Session::put('otp_attempts', 0);

                return response()->json(['success' => true, 'message' => 'OTP sent']);
            } catch (\Throwable $e) {
                Log::error('Twilio SMS exception: '.$e->getMessage());
                return response()->json(['success' => false, 'message' => 'Error sending OTP via SMS'], 500);
            }
        }
    }

    // Verify OTP code entered by the user
    public function verify(Request $request)
    {
        // Validate only the code strictly; phone can be derived from session if omitted by client
        $request->validate([
            'to' => ['nullable','string','max:20'],
            'code' => ['required','string','max:10']
        ]);

        [$sid, $token, $verifySid] = $this->twilioCredentials();

        // If Verify service SID exists, use Verify API; else check custom code in session
        if ($verifySid) {
            try {
                // Use provided phone or fallback to the one stored when sending the OTP
                $toPhone = $request->input('to', Session::get('otp_target_phone'));
                if (!$toPhone) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Phone number context missing. Please send OTP again.'
                    ], 422);
                }
                $response = Http::asForm()
                    ->withBasicAuth($sid, $token)
                    ->post("https://verify.twilio.com/v2/Services/{$verifySid}/VerificationCheck", [
                        'To' => $toPhone,
                        'Code' => $request->input('code'),
                    ]);

                if (!$response->successful()) {
                    $body = null;
                    try { $body = $response->json(); } catch (\Throwable $e) { $body = null; }
                    $detail = $body['message'] ?? ($body['error_message'] ?? 'Invalid OTP');
                    Log::warning('Twilio Verify check error', ['status' => $response->status(), 'body' => $response->body()]);
                    return response()->json(['success' => false, 'message' => $detail], 422);
                }

                $data = $response->json();
                if (($data['status'] ?? null) === 'approved') {
                    Session::put('otp_verified', true);
                    Session::put('otp_verified_at', now()->timestamp);
                    Session::put('otp_verified_phone', $toPhone);
                    return response()->json(['success' => true, 'message' => 'Phone verified']);
                }

                $why = $data['status'] ?? 'verification_failed';
                return response()->json(['success' => false, 'message' => 'Verification failed: '.$why], 422);
            } catch (\Throwable $e) {
                Log::error('Twilio Verify check exception: '.$e->getMessage());
                return response()->json(['success' => false, 'message' => 'Error verifying OTP'], 500);
            }
        } else {
            // Validate custom OTP
            // Use provided phone or fallback to the one stored when sending the OTP
            $to = $request->input('to', Session::get('otp_target_phone'));
            $code = $request->input('code');
            $savedTo = Session::get('otp_target_phone');
            $savedCode = Session::get('otp_custom_code');
            $requestedAt = (int) Session::get('otp_requested_at', 0);
            $attempts = (int) Session::get('otp_attempts', 0);
            $maxAge = 10 * 60; // 10 minutes
            $maxAttempts = 5;

            if (!$to) {
                return response()->json(['success' => false, 'message' => 'Phone number context missing. Please send OTP again.'], 422);
            }
            if (!$savedCode || !$savedTo) {
                return response()->json(['success' => false, 'message' => 'No OTP session found'], 422);
            }
            if ($to !== $savedTo) {
                return response()->json(['success' => false, 'message' => 'Phone number mismatch'], 422);
            }
            if ((now()->timestamp - $requestedAt) > $maxAge) {
                return response()->json(['success' => false, 'message' => 'OTP expired'], 422);
            }
            if ($attempts >= $maxAttempts) {
                return response()->json(['success' => false, 'message' => 'Too many attempts'], 429);
            }

            Session::put('otp_attempts', $attempts + 1);

            if (hash_equals((string)$savedCode, (string)$code)) {
                Session::put('otp_verified', true);
                Session::put('otp_verified_at', now()->timestamp);
                Session::put('otp_verified_phone', $to);
                // Clear the code to prevent reuse
                Session::forget('otp_custom_code');
                Session::forget('otp_attempts');
                return response()->json(['success' => true, 'message' => 'Phone verified']);
            }

            return response()->json(['success' => false, 'message' => 'Invalid OTP'], 422);
        }
    }

    // Reveal the property owner's phone number if OTP verified recently
    public function revealOwnerPhone(Request $request)
    {
        $request->validate([
            'owner_id' => ['required','integer','exists:users,id']
        ]);

        // Check OTP verification in the last 15 minutes
        $verified = Session::get('otp_verified', false);
        $verifiedAt = (int) Session::get('otp_verified_at', 0);
        $maxAge = 15 * 60; // 15 minutes

        if (!$verified || (now()->timestamp - $verifiedAt) > $maxAge) {
            return response()->json(['success' => false, 'message' => 'Verification required'], 403);
        }

        $owner = User::find($request->input('owner_id'));
        if (!$owner) {
            return response()->json(['success' => false, 'message' => 'Owner not found'], 404);
        }

        $phone = $owner->phone ?: '';
        if ($phone === '') {
            return response()->json(['success' => false, 'message' => 'Phone not available'], 404);
        }

        return response()->json(['success' => true, 'phone' => $phone]);
    }
}

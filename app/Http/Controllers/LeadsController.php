<?php

namespace App\Http\Controllers;

use App\Property;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Factories\OTPServiceFactory;

class LeadsController extends Controller
{
    public function store(Request $request)
    {
        $action = $request->input('action');

        // Conditional validation based on action
        $rules = [
            'phone' => 'required|string|max:50',
            'action' => 'required|string|in:verify_phone,verify_otp,capture_lead',
            'property_id' => 'nullable|integer|exists:property,id',
            'owner_id' => 'nullable|integer|exists:users,id',
            'context' => 'nullable|string|in:property,owner,profile,generic'
        ];

        // Optional requested_action indicates the user's intent post verification
        $rules['requested_action'] = 'nullable|string|in:view_number,download_brochure,phone_verified';

        // Add OTP validation when verifying OTP
        if ($action === 'verify_otp') {
            $rules['otp'] = 'required|string|size:4';
        }

        // Add name and email validation for signup
        if ($action === 'signup') {
            $rules['name'] = 'required|string|max:191';
            $rules['email'] = 'nullable|email|max:191|unique:users,email';
        }

        $v = Validator::make($request->all(), $rules);

        if ($v->fails()) {
            return response()->json([
                'status' => 'error', 
                'errors' => $v->errors()
            ], 422);
        }

        // Handle different actions
        switch ($request->input('action')) {
            case 'verify_phone':
                return $this->verifyPhone($request);
            case 'verify_otp':
                return $this->verifyOtp($request);
            case 'capture_lead':
                return $this->captureLeadFromRequest($request);
            default:
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid action',
                    'requires_verification' => true
                ], 400);
        }
    }

    private function captureLeadFromRequest(Request $request)
    {
        try {
            // Get and clean the phone number
            $phone = $request->input('phone');
            $name = $request->input('name');
            $email = $request->input('email');
            $requestedAction = $request->input('requested_action', 'view_number');
            $propertyId = $request->input('property_id');
            $context = $request->input('context', 'generic');

            // Normalize phone number
            $phone = $this->normalizePhoneNumber($phone);

            // Check if lead already exists for this phone and property
            $existingLead = Lead::when(!empty($propertyId), function($query) use ($propertyId) {
                    return $query->where('property_id', $propertyId);
                })
                ->where('phone', $phone)
                ->where('action', $requestedAction ?? 'view_number')
                ->first();

            if ($existingLead) {
                // Update existing lead
                $existingLead->update([
                    'name' => $name ?? $existingLead->name,
                    'email' => $email ?? $existingLead->email,
                    'updated_at' => now()
                ]);
                return $existingLead;
            }

            // Create new lead
            $lead = Lead::create([
                'name' => $name ?? null,
                'phone' => $phone,
                'email' => $email ?? null,
                'action' => $requestedAction ?? 'view_number',
                'property_id' => $propertyId ?? null,
                'ip' => $request->ip(),
                'user_id' => \Auth::check() ? \Auth::id() : null,
                'meta' => [
                    'user_agent' => $request->userAgent(),
                    'context' => $context ?? null,
                    'referrer' => $request->header('referer')
                ]
            ]);

            // Send notification to property owner if applicable
            // Optional: notify property owner if property context is available
            // if (!empty($propertyId)) { $this->notifyPropertyOwner($lead); }

            Log::info('Lead captured successfully', [
                'name' => $lead->name,
                'phone' => $lead->phone,
                'action' => $lead->action,
                'property_id' => $lead->property_id,
                'lead_id' => $lead->id
            ]);

            return $lead;
        } catch (\Exception $e) {
            Log::error('Failed to capture lead', [
                'error' => $e->getMessage(),
                'payload' => $request->all()
            ]);
            return null;
        }
    }

    /**
     * Normalize phone number by removing non-numeric characters and adding country code if needed
     *
     * @param string $phone
     * @return string
     */
    /**
     * Capture and store lead information
     *
     * @param array $data
     * @return \App\Models\Lead|null
     */
    protected function captureLead(array $data)
    {
        try {
            // Check if lead already exists for this phone and property
            $existingLead = Lead::when(isset($data['property_id']) && !empty($data['property_id']), function($query) use ($data) {
                    return $query->where('property_id', $data['property_id']);
                })
                ->where('phone', $data['phone'])
                ->where('action', $data['action'] ?? 'view_number')
                ->first();

            if ($existingLead) {
                // Update existing lead
                $existingLead->update([
                    'name' => $data['name'] ?? $existingLead->name,
                    'email' => $data['email'] ?? $existingLead->email,
                    'updated_at' => now()
                ]);
                return $existingLead;
            }

            // Create new lead
            $lead = new Lead();
            $lead->name = $data['name'] ?? null;
            $lead->phone = $data['phone'];
            $lead->email = $data['email'] ?? null;
            $lead->action = $data['action'] ?? 'view_number';
            $lead->property_id = $data['property_id'] ?? null;
            $lead->ip = $data['ip'] ?? request()->ip();
            $lead->meta = [
                'user_agent' => $data['user_agent'] ?? request()->userAgent(),
                'context' => $data['context'] ?? null,
                'referrer' => request()->header('referer')
            ];
            
            if (Auth::check()) {
                $lead->user_id = Auth::id();
            } elseif (isset($data['user_id'])) {
                $lead->user_id = $data['user_id'];
            }

            $lead->save();

            // Send notification to property owner if applicable
            if (isset($data['property_id']) || isset($data['owner_id'])) {
                $this->notifyPropertyOwner($lead);
            }

            Log::info('Lead captured successfully', [
                'name' => $lead->name,
                'phone' => $lead->phone,
                'action' => $lead->action,
                'property_id' => $lead->property_id,
                'lead_id' => $lead->id
            ]);

            return $lead;
        } catch (\Exception $e) {
            Log::error('Failed to capture lead', [
                'error' => $e->getMessage(),
                'data' => $data,
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * Normalize phone number by removing non-numeric characters and adding country code if needed
     *
     * @param string $phone
     * @return string
     */
    protected function normalizePhoneNumber($phone)
    {
        if (empty($phone)) {
            return '';
        }

        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Remove leading zeros
        $phone = ltrim($phone, '0');

        // If number is 10 digits, assume it's an Indian number and add 91
        if (strlen($phone) === 10) {
            $phone = '91' . $phone;
        }
        // If number is 11 or 12 digits and starts with 0 or 91, clean it up
        elseif (strlen($phone) === 11 && $phone[0] === '0') {
            $phone = '91' . substr($phone, 1);
        }
        // If number is 12 digits and starts with 91, it's already in the correct format
        elseif (strlen($phone) === 12 && substr($phone, 0, 2) === '91') {
            // Already in correct format
        }
        // For other cases, assume it's already in international format

        return $phone;
    }

    /**
     * Send OTP to the provided phone number
     */
    public function verifyPhone(Request $request)
    {
        try {
            // Normalize phone number
            $phone = $this->normalizePhoneNumber($request->input('phone'));
            $name = $request->input('name');
            $email = $request->input('email');
            $action = $request->input('action', 'verify_phone');
            $requestedAction = $request->input('requested_action', 'view_number');
            $propertyId = $request->input('property_id');
            $ownerId = $request->input('owner_id');
            $context = $request->input('context', 'generic');

            // Generate OTP (4 digits)
            $otp = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
            
            // In production, you would send this OTP via SMS using a service like Twilio
            // For now, we'll just log it and return success
            Log::info('OTP generated', [
                'phone' => $phone,
                'otp' => $otp,
                'action' => $action,
                'property_id' => $propertyId
            ]);

            // Store OTP in session for verification (legacy - keep for compatibility)
            $otpKey = 'otp_' . md5($phone . $action . $propertyId);
            session([$otpKey => [
                'code' => $otp,
                'expires_at' => now()->addMinutes(10), // OTP valid for 10 minutes
                'attempts' => 0,
                'phone' => $phone,
                'name' => $name,
                'email' => $email,
                'property_id' => $propertyId,
                'owner_id' => $ownerId,
                'context' => $context
            ]]);
            $propertyId = $request->input('property_id');

            // Normalize phone: if 10 digits, prefix country code if needed (assume 91 for India)
            if (strlen($phone) == 10) {
                $phone = '91' . $phone;
            }

            // If number is 11 and started with country-less 0 it will now be 10 after stripping; else if it's 11 and still starts with '91' etc, leave as-is.

            // Generate OTP
            $otp = rand(1000, 9999);

            // Store OTP in cache for verification
            \Cache::put('otp_' . $phone, $otp, 600); // 10 minutes

            // Store pending lead data in cache so we can create lead only after verification
            $pending = [
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'requested_action' => $requestedAction,
                'property_id' => $propertyId,
                'owner_id' => $request->input('owner_id'),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now()->toDateTimeString()
            ];

            \Cache::put('pending_lead_' . $phone, $pending, 600);

            // Send OTP via configured provider (Twilio or Fast2SMS)
            try {
                $smsService = OTPServiceFactory::create();
            } catch (\Exception $e) {
                Log::error('OTP provider creation failed', ['error' => $e->getMessage()]);
                return response()->json(['status' => 'error', 'message' => 'OTP provider misconfigured'], 500);
            }

            $message = "Hello {$name}, your verification code is: {$otp}. This code will expire in 10 minutes.";
            $result = $smsService->sendMessage($phone, $message);

            if ($result['success']) {
                return response()->json([
                    'status' => 'ok',
                    'message' => 'OTP sent successfully to your phone number',
                    'phone' => $phone
                ]);
            } else {
                // cleanup pending cache on failure
                \Cache::forget('otp_' . $phone);
                \Cache::forget('pending_lead_' . $phone);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to send OTP: ' . (isset($result['message']) ? $result['message'] : 'Unknown')
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Phone verification error', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 'error',
                'message' => 'Error sending OTP: ' . $e->getMessage()
            ], 500);
        }
    }

    public function verifyOtp(Request $request)
    {
        try {
            // Get and clean the phone number
            $phone = $request->input('phone');
            
            // Log the raw input for debugging
            Log::info('OTP Verification - Raw Input', [
                'raw_phone' => $phone,
                'otp' => $request->input('otp'),
                'all_input' => $request->all()
            ]);
            
            // Clean and format the phone number
            $phone = preg_replace('/\D/', '', $phone);
            $phone = ltrim($phone, '+');
            $phone = preg_replace('/^0+/', '', $phone);
            $otp = $request->input('otp');

            // Ensure consistent phone number format (add country code if missing)
            if (strlen($phone) === 10) {
                $phone = '91' . $phone; // Default to India country code
            }

            // Debug: Log all cache keys for this phone number
            $cacheKeyOtp = 'otp_' . $phone;
            $cacheKeyPending = 'pending_lead_' . $phone;
            
            // Get stored OTP and pending lead data from cache
            $storedOtp = \Cache::get($cacheKeyOtp);
            $pending = \Cache::get($cacheKeyPending);

            // Debug: Log cache retrieval
            Log::info('OTP Cache Check', [
                'phone' => $phone,
                'cache_key_otp' => $cacheKeyOtp,
                'cache_key_pending' => $cacheKeyPending,
                'stored_otp' => $storedOtp ? '***' : 'not found',
                'pending_data' => $pending ? 'exists' : 'not found'
            ]);

            if (!$storedOtp) {
                // Try alternative phone format (without country code)
                $altPhone = (strlen($phone) > 10) ? substr($phone, -10) : $phone;
                $altCacheKeyOtp = 'otp_' . $altPhone;
                $storedOtp = \Cache::get($altCacheKeyOtp);
                
                if ($storedOtp) {
                    $phone = $altPhone; // Use the alternative phone format
                    $cacheKeyOtp = $altCacheKeyOtp;
                    $pending = \Cache::get('pending_lead_' . $altPhone);
                    
                    Log::info('Found OTP with alternative phone format', [
                        'original_phone' => $phone,
                        'alternative_phone' => $altPhone,
                        'cache_key' => $altCacheKeyOtp
                    ]);
                } else {
                    Log::warning('OTP not found during verification', [
                        'phone' => $phone,
                        'alternative_phone' => $altPhone,
                        'cache_key' => $cacheKeyOtp,
                        'alt_cache_key' => $altCacheKeyOtp
                    ]);
                    
                    return response()->json([
                        'status' => 'error',
                        'message' => 'OTP expired or not found. Please request a new OTP.',
                        'debug' => [
                            'phone' => $phone,
                            'cache_key' => $cacheKeyOtp,
                            'alternative_phone' => $altPhone,
                            'alt_cache_key' => $altCacheKeyOtp
                        ]
                    ], 400);
                }
            }

            // Validate OTP format
            $otp = trim($otp);
            if (!preg_match('/^\d{4}$/', $otp)) {
                Log::warning('Invalid OTP format during verification', [
                    'phone' => $phone, 
                    'otp_received' => $otp,
                    'otp_length' => strlen($otp)
                ]);
                
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid OTP format. Please enter a 4-digit OTP.',
                    'debug' => [
                        'otp_received' => $otp,
                        'otp_length' => strlen($otp)
                    ]
                ], 400);
            }

            if (!$pending) {
                Log::warning('Pending lead not found during OTP verification', ['phone' => $phone]);
                return response()->json([
                    'status' => 'error',
                    'message' => 'No pending verification found for this phone. Please request a new OTP.'
                ], 400);
            }

            if ($otp == $storedOtp) {
                // OTP is valid, clear it from cache
                \Cache::forget('otp_' . $phone);
                \Cache::forget('pending_lead_' . $phone);

                // Use pending data for lead creation; fallback to request data if missing
                $leadData = [
                    'name' => isset($pending['name']) ? $pending['name'] : $request->input('name', ''),
                    'phone' => isset($pending['phone']) ? $pending['phone'] : $phone,
                    'email' => isset($pending['email']) ? $pending['email'] : $request->input('email', ''),
                    'action' => isset($pending['requested_action']) ? $pending['requested_action'] : 'phone_verified',
                    'property_id' => isset($pending['property_id']) ? $pending['property_id'] : $request->input('property_id'),
                    'ip' => isset($pending['ip']) ? $pending['ip'] : $request->ip(),
                    'user_agent' => isset($pending['user_agent']) ? $pending['user_agent'] : $request->userAgent(),
                ];

                $lead = $this->captureLead($leadData);

                // Check if this is a login or signup flow
                $isLoginFlow = !isset($pending['name']) || empty($pending['name']);
                
                // Handle user authentication
                $user = null;
                
                // Try to find user by phone (check both with and without country code)
                $userModel = config('auth.providers.users.model');
                
                // Try with the exact phone first
                $user = $userModel::where('phone', $phone)->first();
                
                // If not found, try with country code added/removed
                if (!$user) {
                    if (str_starts_with($phone, '91') && strlen($phone) > 10) {
                        // If phone has country code, try without it
                        $user = $userModel::where('phone', substr($phone, 2))->first();
                    } else {
                        // If phone doesn't have country code, try with it
                        $user = $userModel::where('phone', '91' . $phone)->first();
                    }
                }
                
                // If we have a user, log them in and update the lead
                if ($user) {
                    Auth::login($user, true);
                    
                    // Update the lead with the user ID if not already set
                    if ($lead && !$lead->user_id) {
                        $lead->update(['user_id' => $user->id]);
                    }
                }

                // Prepare reveal data depending on requested action
                $reveal = [];
                // If a property_id was provided, prefer property-based reveal
                if (!empty($leadData['property_id'])) {
                    $property = Property::find($leadData['property_id']);
                    if ($property) {
                        if ($leadData['action'] === 'view_number' || $leadData['action'] === 'phone_verified') {
                            $reveal['phone'] = $property->phone;
                        }
                        if ($leadData['action'] === 'download_brochure') {
                            if ($property->brochure) {
                                $reveal['brochure_url'] = url('/' . $property->brochure);
                            }
                        }
                    }
                }

                // If owner_id was provided in the pending lead (sidebar flow), reveal owner's phone
                if (empty($reveal['phone']) && !empty($pending['owner_id'])) {
                    try {
                        $ownerPhone = get_user_info($pending['owner_id'], 'phone');
                        if (!empty($ownerPhone)) {
                            $reveal['phone'] = $ownerPhone;
                        }
                    } catch (\Exception $e) {
                        Log::warning('Failed to fetch owner phone for reveal', ['owner_id' => $pending['owner_id'], 'error' => $e->getMessage()]);
                    }
                }

                Log::info('Phone verified and lead captured', [
                    'phone' => $phone,
                    'lead_id' => $lead ? $lead->id : null
                ]);

                return response()->json([
                    'status' => 'ok',
                    'message' => 'OTP verified successfully',
                    'reveal' => $reveal
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid OTP'
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('OTP verification error', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 'error',
                'message' => 'Error verifying OTP: ' . $e->getMessage()
            ], 500);
        }
    }

    // Admin listing
    public function adminIndex()
    {
        // Fetch paginated leads with property relation
        try {
            $leads = Lead::with('property')->orderBy('created_at', 'desc')->paginate(20);
            $total = Lead::count();
            Log::info('Admin leads loaded', ['total_leads' => $total]);
        } catch (\Exception $e) {
            Log::error('Failed to load leads for admin', ['error' => $e->getMessage()]);
            $leads = collect();
            $total = 0;
        }

        return view('admin.pages.leads.index', compact('leads', 'total'));
    }

    // User listing (optional)
    public function userIndex()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        try {
            // Leads where user is the owner of the property
            $leads = Lead::whereHas('property', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->with('property')->orderBy('created_at', 'desc')->paginate(20);
        } catch (\Exception $e) {
            Log::error('Failed to load user leads', ['error' => $e->getMessage(), 'user_id' => $user->id]);
            $leads = collect();
        }

        return view('user.leads.index', compact('leads'));
    }

    /**
     * Notify property owner about a new lead
     *
     * @param \App\Models\Lead $lead
     * @return void
     */
    protected function notifyPropertyOwner(\App\Models\Lead $lead)
    {
        try {
            // Get the property and owner information
            $property = null;
            $owner = null;
            
            // Try to get property if property_id is set
            if ($lead->property_id) {
                $property = \App\Property::find($lead->property_id);
                if ($property && $property->user) {
                    $owner = $property->user;
                }
            }
            
            // If no property but owner_id is set, get owner directly
            if (!$owner && $lead->owner_id) {
                $owner = \App\User::find($lead->owner_id);
            }
            
            // If we have an owner, send notification
            if ($owner) {
                // Prepare notification data
                $notificationData = [
                    'lead_id' => $lead->id,
                    'lead_name' => $lead->name ?? 'A user',
                    'lead_phone' => $lead->phone,
                    'lead_email' => $lead->email,
                    'property_id' => $lead->property_id,
                    'property_title' => $property ? $property->title : 'Your property',
                    'action' => $lead->action ?? 'viewed',
                    'timestamp' => now()->toDateTimeString(),
                ];
                
                // Log the notification
                \Illuminate\Support\Facades\Log::info('Sending lead notification to owner', [
                    'owner_id' => $owner->id,
                    'lead_id' => $lead->id,
                    'property_id' => $lead->property_id,
                ]);
                
                // Here you can implement the actual notification logic
                // For example, sending email, SMS, or in-app notification
                
                // Example: Send email notification
                if ($owner->email) {
                    try {
                        \Illuminate\Support\Facades\Mail::to($owner->email)->send(
                            new \App\Mail\NewLeadNotification($notificationData)
                        );
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Failed to send lead notification email', [
                            'error' => $e->getMessage(),
                            'owner_id' => $owner->id,
                            'email' => $owner->email,
                        ]);
                    }
                }
                
                // Example: Send SMS notification if phone number exists
                if ($owner->phone) {
                    try {
                        $message = "New lead for {$notificationData['property_title']}: " . 
                                 "{$notificationData['lead_name']} ({$notificationData['lead_phone']})";
                        
                        // You would typically use your SMS service here
                        // For example: \App\Services\SmsService::send($owner->phone, $message);
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Failed to send lead notification SMS', [
                            'error' => $e->getMessage(),
                            'owner_id' => $owner->id,
                            'phone' => $owner->phone,
                        ]);
                    }
                }
                
                // Store notification in database if you have a notifications table
                try {
                    $owner->notifications()->create([
                        'type' => 'App\Notifications\NewLead',
                        'data' => $notificationData,
                        'read_at' => null,
                    ]);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Failed to store lead notification', [
                        'error' => $e->getMessage(),
                        'owner_id' => $owner->id,
                    ]);
                }
            }
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error in notifyPropertyOwner', [
                'error' => $e->getMessage(),
                'lead_id' => $lead->id ?? null,
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Mail\NewLeadNotification;
use Illuminate\Support\Facades\Mail;

// Test email route - only available in local/development environment
if (app()->environment('local', 'development')) {
    Route::get('/test-email', function () {
        try {
            $leadData = [
                'property_title' => 'Test Property',
                'lead_name' => 'Test User',
                'lead_phone' => '1234567890',
                'lead_email' => 'test@example.com',
                'action' => 'view_number',
                'timestamp' => now()->toDateTimeString(),
            ];

            // Send test email
            Mail::to('siva.frontdev@gmail.com')->send(new NewLeadNotification($leadData));

            return response()->json([
                'status' => 'success',
                'message' => 'Test email sent successfully!',
                'to' => 'siva.frontdev@gmail.com',
                'data' => $leadData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send test email',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    });
}

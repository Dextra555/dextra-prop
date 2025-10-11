<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test 
                            {--to= : The email address to send the test email to}
                            {--driver= : The mail driver to use (smtp, log, etc.)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test email to verify email configuration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get recipient email from options or ask for it
        $to = $this->option('to') ?: $this->ask('Enter the recipient email address');
        
        // Validate email
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $this->error("Invalid email address: {$to}");
            return 1;
        }
        
        // Get mailer driver if specified
        if ($driver = $this->option('driver')) {
            config(['mail.default' => $driver]);
        }
        
        $this->info("Sending test email to: {$to}");
        $this->info("Using mail driver: " . config('mail.default'));
        
        // Prepare test data
        $leadData = [
            'property_title' => 'Test Property',
            'lead_name' => 'Test User',
            'lead_phone' => '1234567890',
            'lead_email' => 'test@example.com',
            'action' => 'view_number',
            'property_id' => 1,
            'timestamp' => now()->toDateTimeString(),
        ];
        
        try {
            // Test connection to mail server
            $this->info("Testing connection to mail server...");
            
            // Send test email
            Mail::to($to)->send(new \App\Mail\NewLeadNotification($leadData));
            
            $this->info("✅ Test email sent successfully!");
            $this->info("Check your email at: {$to}");
            
            // Display email preview in console for development
            if (app()->environment('local')) {
                $this->info("\nEmail Preview:");
                $this->info("========================================");
                $this->info("Subject: New Lead for {$leadData['property_title']}");
                $this->info("To: {$to}");
                $this->info("From: " . config('mail.from.address') . " (" . config('mail.from.name') . ")");
                $this->info("========================================\n");
            }
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error("❌ Failed to send test email");
            $this->error("Error: " . $e->getMessage());
            
            // Provide troubleshooting tips
            $this->warn("\nTroubleshooting Tips:");
            $this->line("1. Check your .env file for correct mail settings");
            $this->line("2. Verify your SMTP credentials");
            $this->line("3. Check if your mail server is running and accessible");
            $this->line("4. Try using a different mail driver with --driver=log to test without sending actual emails");
            
            if ($this->option('verbose')) {
                $this->error("\nStack Trace:");
                $this->line($e->getTraceAsString());
            }
            
            return 1;
        }
    }
}

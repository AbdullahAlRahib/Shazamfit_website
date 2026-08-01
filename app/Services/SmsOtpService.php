<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Twilio\Rest\Client;

class SmsOtpService
{
    protected bool $sandbox;

    public function __construct()
    {
        $this->sandbox = (bool) config('services.twilio.sandbox', true);
    }

    /**
     * Send an OTP SMS. In sandbox mode this uses Twilio's free Test
     * Credentials (no real SMS, no charge) and returns the OTP back to the
     * caller so it can be shown on-screen for development/testing. In live
     * mode it sends a real SMS via your paid Twilio number and does NOT
     * return the OTP.
     *
     * @return array{sent: bool, sandbox: bool, otp_for_display: ?string, error: ?string}
     */
    public function send(string $phone, string $otp): array
    {
        $message = "Shazam Fit login code: {$otp}. This code will expire in 10 minutes.";

        if ($this->sandbox) {
            return $this->sendSandbox($phone, $message, $otp);
        }

        return $this->sendLive($phone, $message);
    }

    protected function sendSandbox(string $phone, string $message, string $otp): array
    {
        $sid   = config('services.twilio.test_sid');
        $token = config('services.twilio.test_token');
        $from  = config('services.twilio.test_from');

        // If test credentials aren't configured yet, just log — still 100% free.
        if (!$sid || !$token) {
            Log::info("[SANDBOX SMS - no Twilio test credentials set] To: {$phone} | {$message}");
            return ['sent' => true, 'sandbox' => true, 'otp_for_display' => $otp, 'error' => null];
        }

        try {
            $client = new Client($sid, $token);
            $client->messages->create($phone, [
                'from' => $from,
                'body' => $message,
            ]);
            Log::info("[SANDBOX SMS via Twilio test credentials] To: {$phone} | OTP: {$otp}");

            return ['sent' => true, 'sandbox' => true, 'otp_for_display' => $otp, 'error' => null];
        } catch (\Exception $e) {
            Log::warning('Twilio sandbox send failed: ' . $e->getMessage());
            // Sandbox should never actually block the flow — fall back to log-only.
            return ['sent' => true, 'sandbox' => true, 'otp_for_display' => $otp, 'error' => null];
        }
    }

    protected function sendLive(string $phone, string $message): array
    {
        $sid   = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from  = config('services.twilio.from');

        if (!$sid || !$token || !$from) {
            Log::error('Twilio live credentials are missing. Set TWILIO_ACCOUNT_SID, TWILIO_AUTH_TOKEN, TWILIO_FROM_NUMBER.');
            return ['sent' => false, 'sandbox' => false, 'otp_for_display' => null, 'error' => 'SMS service is not configured yet.'];
        }

        try {
            $client = new Client($sid, $token);
            $client->messages->create($phone, [
                'from' => $from,
                'body' => $message,
            ]);

            return ['sent' => true, 'sandbox' => false, 'otp_for_display' => null, 'error' => null];
        } catch (\Exception $e) {
            Log::error('Twilio live send failed: ' . $e->getMessage());
            return ['sent' => false, 'sandbox' => false, 'otp_for_display' => null, 'error' => 'Failed to send SMS. Please try again.'];
        }
    }
}

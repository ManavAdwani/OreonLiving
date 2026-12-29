<?php

namespace App\Services;

use App\Mail\CheckoutOtpMail;
use App\Models\CheckoutOtp;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    public const EXPIRY_MINUTES = 10;

    public const MAX_ATTEMPTS = 5;

    /**
     * Normalize email or 10-digit Indian phone number.
     */
    public function normalizeRecipient(string $channel, string $recipient): string
    {
        if ($channel === 'email') {
            return strtolower(trim($recipient));
        }

        $digits = preg_replace('/\D+/', '', $recipient);
        if (strlen($digits) > 10) {
            $digits = substr($digits, -10);
        }

        return $digits;
    }

    /**
     * Generate and send an OTP via email or SMS.
     *
     * @return array{success: bool, message: string, channel: string, recipient: string, dev_otp?: string}
     */
    public function send(string $channel, string $recipient, ?User $user = null): array
    {
        $normalized = $this->normalizeRecipient($channel, $recipient);

        $recent = CheckoutOtp::where('channel', $channel)
            ->where('recipient', $normalized)
            ->where('created_at', '>=', now()->subSeconds(30))
            ->latest()
            ->first();

        if ($recent) {
            return [
                'success' => false,
                'channel' => $channel,
                'recipient' => $normalized,
                'message' => 'Please wait 30 seconds before requesting another verification code.',
            ];
        }

        $code = (string) random_int(100000, 999999);

        CheckoutOtp::where('channel', $channel)
            ->where('recipient', $normalized)
            ->whereNull('verified_at')
            ->delete();

        CheckoutOtp::create([
            'user_id' => $user?->id,
            'channel' => $channel,
            'recipient' => $normalized,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
            'attempts' => 0,
        ]);

        $deliveryMode = 'live';

        if ($channel === 'email') {
            $deliveryMode = $this->dispatchEmailOtp($normalized, $code);
        } else {
            $deliveryMode = $this->dispatchSmsOtp($normalized, $code);
        }

        $response = [
            'success' => true,
            'channel' => $channel,
            'recipient' => $normalized,
            'message' => $channel === 'email'
                ? 'A 6-digit verification code has been sent to your email address.'
                : 'A 6-digit verification code has been sent to your mobile number.',
        ];

        // Only expose a test OTP hint on local environments using log drivers
        if ($deliveryMode === 'log' && config('app.env') === 'local' && config('app.debug')) {
            $response['dev_otp'] = $code;
            $response['message'] .= " (Local test mode code: {$code})";
        }

        return $response;
    }

    /**
     * Verify a submitted OTP code for the given channel and recipient.
     *
     * @return array{success: bool, message: string, channel: string, recipient: string}
     */
    public function verify(string $channel, string $recipient, string $code): array
    {
        $normalized = $this->normalizeRecipient($channel, $recipient);

        $otp = CheckoutOtp::where('channel', $channel)
            ->where('recipient', $normalized)
            ->latest()
            ->first();

        if (! $otp) {
            return [
                'success' => false,
                'channel' => $channel,
                'recipient' => $normalized,
                'message' => 'No active verification code found. Please request a new OTP.',
            ];
        }

        if ($otp->isVerified()) {
            return [
                'success' => true,
                'channel' => $channel,
                'recipient' => $normalized,
                'message' => ucfirst($channel).' is already verified.',
            ];
        }

        if ($otp->isExpired()) {
            return [
                'success' => false,
                'channel' => $channel,
                'recipient' => $normalized,
                'message' => 'This verification code has expired. Please request a new OTP.',
            ];
        }

        if ($otp->attempts >= self::MAX_ATTEMPTS) {
            return [
                'success' => false,
                'channel' => $channel,
                'recipient' => $normalized,
                'message' => 'Maximum verification attempts exceeded. Please request a new OTP.',
            ];
        }

        $otp->increment('attempts');

        if (! Hash::check(trim($code), $otp->code_hash)) {
            return [
                'success' => false,
                'channel' => $channel,
                'recipient' => $normalized,
                'message' => 'Invalid verification code. Please check and try again.',
            ];
        }

        $otp->update(['verified_at' => now()]);

        return [
            'success' => true,
            'channel' => $channel,
            'recipient' => $normalized,
            'message' => $channel === 'email'
                ? 'Email address verified successfully.'
                : 'Mobile number verified successfully.',
        ];
    }

    /**
     * Check whether the given channel and recipient was verified within the past 2 hours.
     */
    public function isVerifiedRecently(string $channel, string $recipient, int $hours = 2): bool
    {
        $normalized = $this->normalizeRecipient($channel, $recipient);

        return CheckoutOtp::where('channel', $channel)
            ->where('recipient', $normalized)
            ->whereNotNull('verified_at')
            ->where('verified_at', '>=', now()->subHours($hours))
            ->exists();
    }

    protected function dispatchEmailOtp(string $email, string $code): string
    {
        $mailer = config('mail.default');

        try {
            Mail::to($email)->send(new CheckoutOtpMail($code, self::EXPIRY_MINUTES));
        } catch (\Throwable $e) {
            Log::error("Failed sending checkout email OTP to {$email}: {$e->getMessage()}");

            return 'log';
        }

        return in_array($mailer, ['log', 'array'], true) ? 'log' : 'live';
    }

    protected function dispatchSmsOtp(string $phone, string $code): string
    {
        $driver = config('services.sms.driver', 'log');
        $message = "Your Oréon Living verification code is {$code}. Valid for ".self::EXPIRY_MINUTES.' minutes.';

        if ($driver === 'msg91' && config('services.sms.msg91_auth_key') && config('services.sms.msg91_template_id')) {
            try {
                $response = Http::withHeaders([
                    'authkey' => config('services.sms.msg91_auth_key'),
                    'Content-Type' => 'application/json',
                ])->post('https://control.msg91.com/api/v5/flow/', [
                    'template_id' => config('services.sms.msg91_template_id'),
                    'recipients' => [
                        [
                            'mobiles' => '91'.$phone,
                            'OTP' => $code,
                        ],
                    ],
                ]);

                if ($response->successful()) {
                    return 'live';
                }
                Log::warning('MSG91 SMS OTP failed', ['status' => $response->status(), 'body' => $response->body()]);
            } catch (\Throwable $e) {
                Log::error("MSG91 SMS OTP exception: {$e->getMessage()}");
            }
        }

        if ($driver === 'twilio' && config('services.sms.twilio_sid') && config('services.sms.twilio_token') && config('services.sms.twilio_from')) {
            try {
                $sid = config('services.sms.twilio_sid');
                $response = Http::withBasicAuth($sid, config('services.sms.twilio_token'))
                    ->asForm()
                    ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                        'From' => config('services.sms.twilio_from'),
                        'To' => '+91'.$phone,
                        'Body' => $message,
                    ]);

                if ($response->successful()) {
                    return 'live';
                }
                Log::warning('Twilio SMS OTP failed', ['status' => $response->status(), 'body' => $response->body()]);
            } catch (\Throwable $e) {
                Log::error("Twilio SMS OTP exception: {$e->getMessage()}");
            }
        }

        if ($driver === 'webhook' && config('services.sms.webhook_url')) {
            try {
                $response = Http::post(config('services.sms.webhook_url'), [
                    'phone' => '+91'.$phone,
                    'otp' => $code,
                    'message' => $message,
                ]);
                if ($response->successful()) {
                    return 'live';
                }
            } catch (\Throwable $e) {
                Log::error("Webhook SMS OTP exception: {$e->getMessage()}");
            }
        }

        Log::info("Oréon Living SMS OTP [driver={$driver}] for +91{$phone}: {$code}");

        return 'log';
    }
}


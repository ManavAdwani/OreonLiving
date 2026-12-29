<?php

namespace App\Services;

use App\Models\Order;
use App\Models\WhatsappLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Format Indian phone number to E.164 digits without leading '+'.
     */
    public function formatPhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (strlen($digits) === 10) {
            return '91'.$digits;
        }

        return $digits;
    }

    /**
     * Send an automated WhatsApp message confirming the order and asking the customer to verify delivery details.
     */
    public function sendOrderDeliveryConfirmation(Order $order): WhatsappLog
    {
        $order->loadMissing('items');

        $address = $order->shipping_address ?? [];
        $addressLine = trim(implode(', ', array_filter([
            $address['address_line_1'] ?? null,
            $address['address_line_2'] ?? null,
            $address['city'] ?? null,
            $address['state'] ?? null,
        ])));
        $pin = $address['postal_code'] ?? '';

        $itemsSummary = $order->items
            ->map(fn ($item): string => "{$item->quantity}x {$item->product_name}")
            ->implode(', ');

        $message = "Namaste {$order->customer_name},\n\n"
            ."Thank you for ordering from Oréon Living! Your UPI payment for Order #{$order->order_number} (₹".number_format((float) $order->total, 2).") has been confirmed.\n\n"
            ."Items: {$itemsSummary}\n"
            ."Delivery Address: {$addressLine}"
            .($pin !== '' ? " - {$pin}" : '')."\n\n"
            .'Please reply YES to confirm your delivery details are correct, or reply with any correction before we dispatch your handcrafted pieces.';

        $recipient = $this->formatPhone($order->customer_phone);
        $driver = config('services.whatsapp.driver', 'log');
        $status = 'logged';
        $providerResponse = null;

        if ($driver === 'meta' && config('services.whatsapp.token') && config('services.whatsapp.phone_number_id')) {
            try {
                $phoneNumberId = config('services.whatsapp.phone_number_id');
                $response = Http::withToken(config('services.whatsapp.token'))
                    ->post("https://graph.facebook.com/v20.0/{$phoneNumberId}/messages", [
                        'messaging_product' => 'whatsapp',
                        'to' => $recipient,
                        'type' => 'text',
                        'text' => [
                            'preview_url' => false,
                            'body' => $message,
                        ],
                    ]);

                $providerResponse = $response->body();
                if ($response->successful()) {
                    $status = 'sent';
                } else {
                    $status = 'failed';
                    Log::warning('Meta WhatsApp API failed', ['order' => $order->order_number, 'status' => $response->status(), 'body' => $providerResponse]);
                }
            } catch (\Throwable $e) {
                $status = 'failed';
                $providerResponse = $e->getMessage();
                Log::error("Meta WhatsApp API exception for Order #{$order->order_number}: {$e->getMessage()}");
            }
        } elseif ($driver === 'webhook' && config('services.whatsapp.webhook_url')) {
            try {
                $response = Http::post(config('services.whatsapp.webhook_url'), [
                    'order_number' => $order->order_number,
                    'phone' => $recipient,
                    'customer_name' => $order->customer_name,
                    'message' => $message,
                ]);

                $providerResponse = $response->body();
                $status = $response->successful() ? 'sent' : 'failed';
            } catch (\Throwable $e) {
                $status = 'failed';
                $providerResponse = $e->getMessage();
                Log::error("WhatsApp webhook exception for Order #{$order->order_number}: {$e->getMessage()}");
            }
        } else {
            Log::info("Oréon Living WhatsApp Confirmation [driver={$driver}] to +{$recipient} for Order #{$order->order_number}:\n{$message}");
        }

        $log = WhatsappLog::create([
            'order_id' => $order->id,
            'recipient_phone' => $recipient,
            'message' => $message,
            'provider' => $driver,
            'status' => $status,
            'provider_response' => $providerResponse,
        ]);

        $order->update([
            'whatsapp_confirmation_sent_at' => now(),
            'whatsapp_confirmation_status' => $status,
        ]);

        return $log;
    }
}


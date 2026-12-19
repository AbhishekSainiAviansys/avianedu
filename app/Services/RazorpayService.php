<?php

namespace App\Services;

use App\Models\Credential;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RazorpayService
{
    private function credentials(): array
    {
        $credential = Credential::where('title', 'razorpay api test mode')->where('status', 'Active')->orderByDesc('id')->first();
        $key = $credential ? $credential->public : config('services.razorpay.key_id');
        $secret = $credential ? $credential->private : config('services.razorpay.key_secret');

        if (!$key || !$secret) {
            throw new RuntimeException('Razorpay test credentials are not configured. Set RAZORPAY_KEY_ID and RAZORPAY_KEY_SECRET.');
        }

        return [$key, $secret];
    }

    public function createOrder(int $amountInPaise, string $receipt, array $notes = []): array
    {
        [$key, $secret] = $this->credentials();

        return Http::withBasicAuth($key, $secret)
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => $amountInPaise,
                'currency' => 'INR',
                'receipt' => $receipt,
                'notes' => $notes,
            ])
            ->throw()
            ->json();
    }

    public function keyId(): string
    {
        [$key] = $this->credentials();
        return $key;
    }

    public function verifySignature(string $orderId, string $paymentId, string $signature): bool
    {
        [, $secret] = $this->credentials();
        $expected = hash_hmac('sha256', $orderId.'|'.$paymentId, $secret);

        return hash_equals($expected, $signature);
    }
}

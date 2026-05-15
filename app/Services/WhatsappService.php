<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    protected string $token;

    public function __construct()
    {
        $this->token = config('services.fonnte.token');
    }

    public function send(string $phone, string $message): bool
    {
        $phone = '62' . ltrim($phone, '0');

        $response = Http::withHeaders([
            'Authorization' => $this->token,
        ])->post('https://api.fonnte.com/send', [
            'target'  => $phone,
            'message' => $message,
        ]);

        Log::info('WA Send', [
            'phone'    => $phone,
            'token'    => $this->token,
            'status'   => $response->status(),
            'response' => $response->json(),
        ]);

        return $response->successful();
    }
}
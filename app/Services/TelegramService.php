<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected string $token;
    protected string $chatId;
    protected string $baseUrl;

    public function __construct()
    {
        $this->token = config('services.telegram.token');
        $this->chatId = config('services.telegram.chat_id');
        $this->baseUrl = "https://api.telegram.org/bot{$this->token}";
    }

    public function sendMessage(string $text, ?string $replyMarkup = null): bool
    {
        if (empty($this->token) || empty($this->chatId)) {
            Log::warning('Telegram config belum diisi (TELEGRAM_BOT_TOKEN / TELEGRAM_CHAT_ID)');
            return false;
        }

        $payload = [
            'chat_id' => $this->chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ];

        if ($replyMarkup) {
            $payload['reply_markup'] = $replyMarkup;
        }

        try {
            $response = Http::timeout(10)
                ->post("{$this->baseUrl}/sendMessage", $payload);

            if ($response->successful()) {
                return true;
            }

            Log::error('Telegram API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('Telegram kirim pesan gagal: ' . $e->getMessage());
            return false;
        }
    }

    public function sendWithButton(string $text, string $buttonText, string $buttonUrl): bool
    {
        $markup = json_encode([
            'inline_keyboard' => [
                [
                    ['text' => $buttonText, 'url' => $buttonUrl],
                ],
            ],
        ]);

        return $this->sendMessage($text, $markup);
    }
}

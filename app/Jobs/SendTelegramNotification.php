<?php

namespace App\Jobs;

use App\Services\TelegramService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendTelegramNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 15;

    public function __construct(
        public string $message,
        public ?string $buttonText = null,
        public ?string $buttonUrl = null,
    ) {}

    public function handle(TelegramService $telegram): void
    {
        $hasValidHttpsUrl = $this->buttonUrl
            && str_starts_with($this->buttonUrl, 'https://');

        if ($this->buttonText && $hasValidHttpsUrl) {
            $telegram->sendWithButton($this->message, $this->buttonText, $this->buttonUrl);
        } else {
            $telegram->sendMessage($this->message);
        }
    }
}

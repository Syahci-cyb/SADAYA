<?php

namespace App\Mail;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewDonationNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Donation $donation,
        public Campaign $campaign,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[MPS Indonesia] Donasi Baru Perlu Divalidasi - ' . number_format($this->donation->amount, 0, ',', '.'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new_donation_notification',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

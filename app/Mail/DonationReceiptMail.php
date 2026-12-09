<?php

namespace App\Mail;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonationReceiptMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Donation $donation)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kuitansi Donasi MPS Indonesia: ' . $this->donation->order_id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.donation_receipt',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

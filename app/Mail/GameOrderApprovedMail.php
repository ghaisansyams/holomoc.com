<?php

namespace App\Mail;

use App\Models\GameOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;

class GameOrderApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public GameOrder $gameOrder;
    public string $licenseKey;

    public function __construct(GameOrder $gameOrder, string $licenseKey)
    {
        $this->gameOrder = $gameOrder;
        $this->licenseKey = $licenseKey;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Game Order Approved - ' . $this->gameOrder->order_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.game-order-approved',
            with: [
                'gameOrder' => $this->gameOrder,
                'licenseKey' => $this->licenseKey,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
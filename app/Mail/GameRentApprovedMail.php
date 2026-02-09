<?php

namespace App\Mail;

use App\Models\GameRent;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;

class GameRentApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public GameRent $gameRent;

    public function __construct(GameRent $gameRent)
    {
        $this->gameRent = $gameRent;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Game Rent Approved - ' . $this->gameRent->order_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.game-rent-approved',
            with: [
                'gameRent' => $this->gameRent,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
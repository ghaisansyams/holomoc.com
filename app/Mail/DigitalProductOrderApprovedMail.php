<?php

namespace App\Mail;

use App\Models\DigitalProductOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;

class DigitalProductOrderApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public DigitalProductOrder $digitalProductOrder;

    public function __construct(DigitalProductOrder $digitalProductOrder)
    {
        $this->digitalProductOrder = $digitalProductOrder;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Digital Product Order Approved - ' . $this->digitalProductOrder->order_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.digital-product-order-approved',
            with: [
                'digitalProductOrder' => $this->digitalProductOrder,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
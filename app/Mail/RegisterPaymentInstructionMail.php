<?php

namespace App\Mail;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class RegisterPaymentInstructionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;

    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction->load(['package', 'bank']);
    }

    public function build()
    {
        return $this->subject('Instruksi Pembayaran untuk Transaksi #' . $this->transaction->transaction_number)
            ->view('emails.register-payment-instruction');
    }
}

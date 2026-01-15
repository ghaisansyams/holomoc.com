<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class RegisterPaymentSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;
    public $password;
    public $setNewPasswordURL;

    public function __construct($transaction, $password, $token)
    {
        $this->transaction = $transaction;
        $this->password = $password;
        $this->setNewPasswordURL = config('app.url') . '/reset-password?token=' . $token;
    }

    public function build()
    {
        return $this->subject('Pendaftaran Anda Telah Berhasil')
                    ->view('emails.register-payment-success');
    }
}

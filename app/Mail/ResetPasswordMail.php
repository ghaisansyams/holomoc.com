<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $setNewPasswordURL;

    public function __construct($user, $token)
    {
        $this->user = $user;
        $this->setNewPasswordURL = config('app.url') . '/reset-password?token=' . $token;
    }

    public function build()
    {
        return $this->subject('Permintaan Reset Password Akun Anda')
                    ->view('emails.reset-password');
    }
}

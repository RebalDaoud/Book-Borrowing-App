<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpCodeMail extends Mailable
{
    //This allows the message to be queued and its properties to be safely 
    //sequenced when passed to the background agent.
    use Queueable, SerializesModels;

    public function __construct(
        //readonly: It prevents modifying the code or the expiry date after the
        //object has been created, thus protecting the message from accidental 
        //changes during transmission.
        public readonly string $code,
        public readonly int $expiresInMinutes = 2,
    ) {}

    //Mailing metadata such as address identifies the mailing address, like (subject).
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Verification code to reset password',
        );
    }

    //Link the class to the presentation file in blade 
    public function content(): Content
    {
        return new Content(
            view: 'emails.otp-code',
        );
    }
}
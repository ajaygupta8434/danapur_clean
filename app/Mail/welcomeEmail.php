<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $username; // ✅ username store karne ke liye

    // ✅ Constructor me username pass karo
    public function __construct($username)
    {
        $this->username = $username;
    }

    // ✅ Email subject
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to Our Website',
        );
    }

    // ✅ Email content (blade template)
    public function content(): Content
    {
        return new Content(
            view: 'welcome', // yaha tumhare blade file ka path
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

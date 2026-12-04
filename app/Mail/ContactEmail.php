<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $body;

    public function __construct(string $name, string $body)
    {
        $this->name = $name;
        $this->body = $body;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nova mensagem de contacto - SoundBase',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'contacts.email',
            with: [
                'name' => $this->name,
                'body' => $this->body,
            ],
        );
    }
}


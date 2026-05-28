<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Recuperer_senha extends Mailable
{
    use Queueable, SerializesModels;

    protected string $empresa;
    protected string $email;
    protected string $password;
     
    public function __construct($empresa, $email, $password)
    {
        $this->empresa = $empresa;
        $this->email = $email;
        $this->password = $password;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Recuperar palavra-passe',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'empresa.recuperer_senha',
            with: [
                'empresa' => $this->empresa,
                'email' => $this->email,
                'password' => $this->password,
            ],
        );
    }

  
}

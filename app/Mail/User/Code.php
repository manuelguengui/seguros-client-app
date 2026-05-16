<?php

namespace App\Mail\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Code extends Mailable
{
    use Queueable, SerializesModels;

    protected string $nome;
    protected string $email;
    protected string $code;
     
    public function __construct($nome, $email, $code)
    {
        $this->nome = $nome;
        $this->email = $email;
        $this->code = $code;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tentativa de recuperação da palavra-passe',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'users.mail.code',
            with: [
                'nome' => $this->nome,
                'email' => $this->email,
                'code' => $this->code,
            ],
        );
    }

  
}

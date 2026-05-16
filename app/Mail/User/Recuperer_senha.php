<?php

namespace App\Mail\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Recuperer_senha extends Mailable
{
    use Queueable, SerializesModels;

    protected string $nome;
    protected string $email;
    protected string $password;
     
    public function __construct($nome, $email, $password)
    {
        $this->nome = $nome;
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
            view: 'users.mail.recuperer_senha',
            with: [
                'nome' => $this->nome,
                'email' => $this->email,
                'password' => $this->password,
            ],
        );
    }

  
}

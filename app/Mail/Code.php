<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Code extends Mailable
{
   
    use Queueable, SerializesModels;

    protected string $empresa;
    protected string $email;
    protected string $code;
     
    public function __construct($empresa, $email, $code)
    {
        $this->empresa = $empresa;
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
            view: 'empresa.code',
            with: [
                'empresa' => $this->empresa,
                'email' => $this->email,
                'code' => $this->code,
            ],
        );
    }

  
}

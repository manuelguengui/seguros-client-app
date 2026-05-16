<?php

namespace App\Mail\empresa;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmpresaMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $empresa;
    protected $email;
    protected $password;
    protected $apolice;

    public function __construct($empresa, $email, $password, $apolice)
     {
         $this->empresa = $empresa;
         $this->email = $email;
         $this->password = $password;
         $this->apolice = $apolice;
     }
   

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Empresa Cadastrado',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'empresas.Mail.cadastro',
            with: [
                "empresa"=>$this->empresa,
                "email"=>$this->email,
                "password"=>$this->password,
                "apolice"=>$this->apolice,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

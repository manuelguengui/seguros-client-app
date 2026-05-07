<?php

namespace App\Mail\cadastro;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CadastrarMail extends Mailable
{
    use Queueable, SerializesModels;

    private $password;
    private $user;
    private $email;
    private $curso;
    private $nome;

    public function __construct($password, $user, $email, $nome, $curso="")
    {
        $this->$password = $password;
        $this->$user = $user;
        $this->$email = $email;
        $this->$curso = $curso;
        $this->$nome = $nome;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bem vindo ao centro de formação Stiandressa',

        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        if ($this->user == config("UserTable.USUARIO")[0]) {
            return new Content(
                view: 'aluno.mail.cadastro',
                with: [
                    "nome" => $this->nome,
                    "password" => $this->password,
                    "user" => $this->user,
                    "email" => $this->email,
                    "curso" => $this->curso,
                ],
            );
        } else if ($this->user == config("UserTable.USUARIO")[1]) {
            return new Content(
                view: 'formador.mail.cadastro',
                with: [
                    "nome" => $this->nome,
                    "password" => $this->password,
                    "user" => $this->user,
                    "email" => $this->email,
                    "curso" => $this->curso,
                ],
            );
        }



        return new Content(
            view: 'funcionario.mail.cadastro',
            with: [
                "nome" => $this->nome,
                "password" => $this->password,
                "user" => $this->user,
                "email" => $this->email,
            ],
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

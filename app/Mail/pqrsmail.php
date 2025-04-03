<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class pqrsmail extends Mailable
{
    use Queueable, SerializesModels;
     public $data;
     public $flag_archivo;
     public $numero_radicado;
    /**
     * Create a new message instance.
     */
    public function __construct($data,$flag_archivo,$numero_radicado)
    {
        $this->data = $data;
        $this->flag_archivo = $flag_archivo;
        $this->numero_radicado = $numero_radicado;

    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Datos de PQRS'
        );
    }

    /**
     * Get the message content definition.
     */
    public function build()
    {
        $correo = $this->view('correos.correopqrs');

        // Adjuntar el archivo si existe
        if ($this->flag_archivo) {
            $correo->attach(
                $this->flag_archivo->getRealPath(),
                [
                    'as' => $this->flag_archivo->getClientOriginalName(),
                    'mime' => $this->flag_archivo->getClientMimeType(),
                ]
            );
        }

        return $correo;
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

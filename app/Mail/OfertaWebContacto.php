<?php

namespace App\Mail;

use App\Models\Prospecto;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OfertaWebContacto extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Prospecto $prospecto,
        public string $asuntoMail,
        public string $mensaje,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->asuntoMail,
            replyTo: [env('MAIL_NICOGOBB_USERNAME')],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.oferta-web-contacto',
            with: ['mensajeHtml' => $this->formatearMensaje()],
        );
    }

    private function formatearMensaje(): string
    {
        $html = nl2br(e($this->mensaje));

        return preg_replace_callback('#https?://[^\s<]+#i', function (array $match) {
            $url = $match[0];
            $texto = preg_replace('#^https?://#i', '', $url);
            $texto = rtrim(strtok($texto, '?'), '/');

            return '<a href="' . $url . '" style="color:#00a0c0;">' . $texto . '</a>';
        }, $html);
    }
}

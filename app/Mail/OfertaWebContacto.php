<?php

namespace App\Mail;

use App\Models\Prospecto;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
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
            // Sin esto cae en el `from` global de config/mail.php (contacto@saludar.com.ar,
            // nombre "SaludAR") — Gmail fuerza igual la dirección real de la cuenta autenticada,
            // pero deja pasar el nombre de display, así que el mail salía firmado "SaludAR" desde
            // el Gmail personal. Mismo remitente y reply-to acá a propósito: es un mail personal,
            // no institucional, responder debe ir al mismo lugar desde el que se mandó.
            from: new Address(env('MAIL_NICOGOBB_USERNAME'), 'Nicolás Gobbi'),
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

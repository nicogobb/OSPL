<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AutorizacionRechazada extends Mailable
{
    use Queueable, SerializesModels;

    // Model en vez de Autorizacion: AutUrgente comparte exactamente los mismos campos
    // (ID_DOCUMENTO, NRO_DOC, TITULO, USER_RECHAZO, MOTIVO_RECHAZO) y reutiliza este mismo mail.
    public function __construct(public Model $autorizacion) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Autorización #{$this->autorizacion->ID_DOCUMENTO} rechazada");
    }

    public function content(): Content
    {
        return new Content(view: 'mail.autorizacion-rechazada');
    }
}

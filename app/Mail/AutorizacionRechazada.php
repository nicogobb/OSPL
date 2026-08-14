<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AutorizacionRechazada extends Mailable
{
    use Queueable, SerializesModels;

    // Model en vez de Autorizacion: AutUrgente comparte exactamente los mismos campos
    // (ID_DOCUMENTO, NRO_DOC, TITULO, USER_RECHAZO, MOTIVO_RECHAZO) y reutiliza este mismo mail.
    public function __construct(public Model $autorizacion)
    {
        $this->mailer('smtp_noreply');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Autorización #{$this->autorizacion->ID_DOCUMENTO} rechazada",
            from: new Address(config('mail.from_noreply.address'), config('mail.from_noreply.name')),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.autorizacion-rechazada');
    }
}

<?php

namespace App\Mail;

use App\Models\Autorizacion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AutorizacionAprobada extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Autorizacion $autorizacion)
    {
        $this->mailer('smtp_noreply');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Autorización #{$this->autorizacion->ID_DOCUMENTO} aprobada",
            from: new Address(config('mail.from_noreply.address'), config('mail.from_noreply.name')),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.autorizacion-aprobada');
    }
}

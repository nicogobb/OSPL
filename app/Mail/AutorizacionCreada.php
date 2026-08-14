<?php

namespace App\Mail;

use App\Models\Autorizacion;
use App\Models\Afiliado;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AutorizacionCreada extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Autorizacion $autorizacion,
        public ?Afiliado $afiliado = null
    ) {
        $this->mailer('smtp_noreply');
    }

    public function envelope(): Envelope
    {
        $asunto = "Nueva autorización #{$this->autorizacion->ID_DOCUMENTO} — {$this->autorizacion->TITULO}";
        return new Envelope(
            subject: $asunto,
            from: new Address(config('mail.from_noreply.address'), config('mail.from_noreply.name')),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.autorizacion-creada');
    }
}

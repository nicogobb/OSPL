<?php

namespace App\Mail;

use App\Models\Autorizacion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AutorizacionAprobada extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Autorizacion $autorizacion) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Autorización #{$this->autorizacion->ID_DOCUMENTO} aprobada");
    }

    public function content(): Content
    {
        return new Content(view: 'mail.autorizacion-aprobada');
    }
}

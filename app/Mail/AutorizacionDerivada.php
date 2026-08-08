<?php

namespace App\Mail;

use App\Models\Afiliado;
use App\Models\Autorizacion;
use App\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AutorizacionDerivada extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Autorizacion $autorizacion,
        public ?Afiliado $afiliado,
        public Tenant $tenantOrigen,
        public ?string $observaciones = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Autorización derivada por convenio — {$this->tenantOrigen->shortName()} → #{$this->autorizacion->ID_DOCUMENTO}"
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.autorizacion-derivada');
    }
}

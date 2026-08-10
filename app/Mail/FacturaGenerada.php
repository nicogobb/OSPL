<?php

namespace App\Mail;

use App\Models\SubscriptionPayment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FacturaGenerada extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public SubscriptionPayment $pago,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Factura SaludAR — {$this->pago->subscription->tenant->name}"
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.factura-generada');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPayment extends Model
{
    protected $connection = 'landlord';
    protected $table      = 'subscription_payments';

    protected $fillable = [
        'subscription_id', 'tenant_id', 'mercadopago_payment_id', 'monto', 'status',
        'tusfacturas_comprobante_id', 'tusfacturas_pdf_url', 'pagado_at',
    ];

    protected $casts = [
        'monto'     => 'decimal:2',
        'pagado_at' => 'datetime',
    ];

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}

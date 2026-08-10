<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $connection = 'landlord';
    protected $table      = 'subscriptions';

    // Margen desde "próximo_vencimiento" antes de considerarla vencida — cubre demoras normales
    // de procesamiento de MercadoPago, para no marcar vencido el mismo día que debería cobrar.
    private const DIAS_GRACIA = 3;

    protected $fillable = [
        'tenant_id', 'mercadopago_preapproval_id', 'monto', 'status', 'checkout_url',
        'payer_email', 'cliente_cuit', 'cliente_razon_social',
        'fecha_inicio', 'proximo_vencimiento',
    ];

    protected $casts = [
        'monto'                => 'decimal:2',
        'fecha_inicio'          => 'datetime',
        'proximo_vencimiento'   => 'date',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function payments()
    {
        return $this->hasMany(SubscriptionPayment::class);
    }

    // Solo tiene sentido evaluar vencimiento sobre una suscripción que MercadoPago reporta como
    // activa (autorizada) — "pendiente"/"pausada"/"cancelada" no están "vencidas", están en otro
    // estado. Puramente informativo por ahora: no gatea acceso a nada.
    public function estaVencida(): bool
    {
        if ($this->status !== 'activa' || !$this->proximo_vencimiento) {
            return false;
        }

        return now()->gt($this->proximo_vencimiento->copy()->addDays(self::DIAS_GRACIA));
    }
}

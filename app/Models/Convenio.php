<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Convenio extends Model
{
    protected $connection = 'landlord';
    protected $table      = 'convenios';

    protected $fillable = ['tenant_a_id', 'tenant_b_id', 'activo', 'notas'];

    protected $casts = ['activo' => 'boolean'];

    public function tenantA()
    {
        return $this->belongsTo(Tenant::class, 'tenant_a_id');
    }

    public function tenantB()
    {
        return $this->belongsTo(Tenant::class, 'tenant_b_id');
    }

    // Guarda siempre el par ordenado (id menor primero) para que el unique() de la tabla
    // detecte duplicados sin importar en qué orden se elijan los tenants en el form.
    public static function crear(int $tenantId1, int $tenantId2, ?string $notas = null): self
    {
        [$a, $b] = $tenantId1 < $tenantId2 ? [$tenantId1, $tenantId2] : [$tenantId2, $tenantId1];

        return self::create([
            'tenant_a_id' => $a,
            'tenant_b_id' => $b,
            'activo'      => true,
            'notas'       => $notas,
        ]);
    }
}

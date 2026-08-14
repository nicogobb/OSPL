<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prospecto extends Model
{
    protected $connection = 'landlord';
    protected $table      = 'prospectos';

    public const ESTADOS = ['sin_contactar', 'contactado', 'en_conversacion', 'rebotado', 'descartado', 'convertido'];

    protected $fillable = [
        'fuente_id', 'fuente', 'nombre', 'provincia', 'localidad', 'telefono', 'email', 'web',
        'prioridad', 'motivo', 'estado', 'notas', 'contactado_at',
    ];

    protected $casts = [
        'contactado_at' => 'datetime',
    ];

    // Las cooperativas de salud (INAES) son un público más heterogéneo que RNAS/Mutuales: parte
    // administra un padrón de beneficiarios (mismo perfil de siempre) y parte son prestadoras
    // directas (cooperativas de trabajo médico/enfermería/farmacéutico) para las que el pitch de
    // "gestión de afiliados" no aplica igual — el mensaje agrega una pregunta calificadora para
    // que se autodescarten solas. Usado tanto por el modal de "Mail" (precarga editable) como por
    // el envío automático (routes/console.php, sin edición posible) — una sola fuente de verdad.
    public function asuntoYMensajeDefault(): array
    {
        if ($this->fuente === 'INAES-Cooperativas') {
            return [
                'SaludAR — gestión digital para cooperativas de salud',
                "Buenos días,\n\nSomos SaludAR. Ayudamos a mutuales, obras sociales y cooperativas de salud a digitalizar la gestión de su padrón de socios/beneficiarios, autorizaciones médicas y liquidaciones — sin instalar nada, sin depender de un equipo de IT propio.\n\nPodés ver cómo funciona en una demo online, con datos de prueba, sin necesidad de registrarte: https://saludar.com.ar/?p={$this->id}\n\nEsto aplica si tu cooperativa administra un padrón propio de beneficiarios con cobertura de salud (no solo presta el servicio médico en sí). Si te interesa conocerlo con más detalle, podemos coordinar una llamada breve.\n\nSaludos,\nEquipo SaludAR",
            ];
        }

        return [
            'SaludAR — gestión digital para obras sociales y mutuales',
            "Buenos días,\n\nSomos SaludAR. Ayudamos a obras sociales y mutuales a digitalizar la gestión de afiliados, autorizaciones y liquidaciones — sin instalar nada, sin depender de un equipo de IT propio.\n\nPodés ver cómo funciona en una demo online, con datos de prueba, sin necesidad de registrarte: https://saludar.com.ar/?p={$this->id}\n\nSi te interesa conocerlo con más detalle, podemos coordinar una llamada breve.\n\nSaludos,\nEquipo SaludAR",
        ];
    }
}

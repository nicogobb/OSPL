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
        'prioridad', 'motivo', 'estado', 'notas', 'contactado_at', 'seguimiento_enviado_at',
    ];

    protected $casts = [
        'contactado_at'          => 'datetime',
        'seguimiento_enviado_at' => 'datetime',
    ];

    public function visitas()
    {
        return $this->hasMany(LandingVisit::class);
    }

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

    // Seguimiento automático (ver EnviarSeguimientoProspectos): a quien visitó la demo desde el
    // link del primer mail pero nunca llegó a loguearse, le mandamos las credenciales directo en
    // el cuerpo del mail en vez de asumir que las va a buscar solo en la landing — baja la
    // fricción de "vi el link, no supe con qué usuario entrar, quedó ahí". A propósito NO dice
    // "vimos que entraste" ni nada que revele el tracking de la visita — queda como un simple
    // recordatorio/segundo contacto, no como si estuviéramos vigilando su navegación.
    public function asuntoYMensajeSeguimiento(): array
    {
        return [
            'SaludAR — acceso directo a la demo',
            "Hola de nuevo,\n\nTe habíamos escrito hace unos días sobre SaludAR. Para que sea más fácil probarlo, te dejamos el acceso directo a la demo, sin tener que buscar nada:\n\nDemo: https://test.saludar.com.ar/?p={$this->id}\nUsuario: admin\nContraseña: Demo2026!\n\nEs un ambiente con datos 100% de prueba, podés recorrer los módulos de autorizaciones, auditoría y liquidaciones sin compromiso. Cualquier duda, respondé este mail o coordinamos una llamada breve.\n\nSaludos,\nEquipo SaludAR",
        ];
    }
}

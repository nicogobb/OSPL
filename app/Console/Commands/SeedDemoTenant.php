<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SeedDemoTenant extends Command
{
    protected $signature   = 'tenant:seed-demo {slug : Slug del tenant a poblar con datos de demo (ej: test)}';
    protected $description = 'Vacía y repuebla un tenant con datos 100% ficticios para usar como demo pública';

    // Contraseña compartida publicada en la landing de marketing — un usuario por rol.
    const DEMO_PASSWORD = 'Demo2026!';

    private array $nombres = [
        'Martín', 'Lucía', 'Facundo', 'Camila', 'Nicolás', 'Valentina', 'Franco', 'Agustina',
        'Ezequiel', 'Julieta', 'Matías', 'Sofía', 'Bruno', 'Micaela', 'Ignacio', 'Florencia',
        'Tomás', 'Rocío', 'Joaquín', 'Antonella', 'Federico', 'Milagros', 'Gonzalo', 'Daniela',
        'Sebastián', 'Carla', 'Ramiro', 'Yamila', 'Emanuel', 'Brenda',
    ];

    private array $apellidos = [
        'González', 'Rodríguez', 'Fernández', 'López', 'Díaz', 'Martínez', 'Pérez', 'Sosa',
        'Romero', 'Álvarez', 'Torres', 'Ruiz', 'Ramírez', 'Flores', 'Acosta', 'Benítez',
        'Medina', 'Herrera', 'Aguirre', 'Vera', 'Cabrera', 'Duarte', 'Ojeda', 'Villalba',
        'Ferreyra', 'Coronel', 'Barrios', 'Maidana', 'Zalazar', 'Gimenez',
    ];

    private array $localidades = [
        'Posadas', 'Oberá', 'Eldorado', 'Puerto Iguazú', 'Apóstoles', 'Leandro N. Alem',
        'San Vicente', 'Jardín América', 'Montecarlo', 'Wanda', 'Garupá', 'Candelaria',
    ];

    private array $parentescos = [
        'TITULAR', 'Conyuge', 'Hijo Menor 21', 'Hijo 21 - 25 Estudia', 'Concubino', 'Familiar a Cargo',
    ];

    // Vocabulario médico genérico (categorías de práctica), no información institucional de OSPL.
    private array $prestaciones = [
        ['LAB', 'LABORATORIO'], ['RX', 'RADIOGRAFIA'], ['ECO', 'ECOGRAFIA'], ['ECO TV', 'ECOGRAFIA TRASVAGINAL'],
        ['ECG', 'ELECTROCARDIOGRAMA'], ['IC', 'INTERCONSULTA'], ['FKT', 'FISIOKINESIOTERAPIA'],
        ['PSI', 'PSICOLOGIA'], ['RMN', 'RESONANCIA MAGNETICA'], ['TAC', 'TOMOGRAFIA'],
        ['MX MAMO', 'MAMOGRAFIA'], ['PAP Y COLPO', 'PAP Y COLPOSCOPIA'], ['INT', 'INTERNACION'],
        ['MED', 'MEDICACION'], ['HOLTER', 'HOLTER'], ['EMG', 'ELECTROMIOGRAMA'],
    ];

    private array $diagnosticos = [
        'Control', 'HTA', 'Dbt', 'Control ginecológico', 'Dolor abdominal', 'Chequeo anual',
        'Seguimiento', 'Estudio preoperatorio', 'Control cardiológico', 'Lumbalgia',
    ];

    // Prestadores/profesionales 100% ficticios — a propósito no coinciden con ningún nombre real.
    private array $prestadoresFicticios = [
        'Clínica San Rafael', 'Sanatorio del Parque', 'Instituto Médico Integral',
        'Centro de Diagnóstico Norte', 'Hospital Privado Santa Catalina', 'Clínica Nueva Esperanza',
        'Sanatorio Belgrano', 'Centro Médico Los Álamos', 'Instituto de Diagnóstico por Imágenes',
        'Clínica San Martín',
    ];

    private array $profesionalesFicticios = [
        'Dr. Ricardo Aguilar', 'Dra. Silvina Bazán', 'Dr. Hernán Costa', 'Dra. Paula Ledesma',
        'Dr. Emiliano Roldán', 'Dra. Marisol Peralta',
    ];

    // Solo los módulos habilitados para el tenant "test" (ver config JSON en landlord) — el
    // resto (saludmental/recupero/comun) está deshabilitado a propósito para esta demo.
    private const ROLES = ['admin', 'autorizaciones', 'auditoria', 'liquidaciones'];

    public function handle(): int
    {
        $slug = $this->argument('slug');

        $tenant = Tenant::on('landlord')->where('slug', $slug)->first();
        if (!$tenant) {
            $this->error("No existe un tenant con slug \"{$slug}\".");
            return 1;
        }

        config(['database.connections.tenant.database' => $tenant->database]);
        DB::purge('tenant');
        $db = DB::connection('tenant');

        $this->info("Re-sembrando tenant \"{$tenant->name}\" (DB: {$tenant->database}) con datos ficticios...");

        $db->table('records')->truncate();
        foreach (['historia_clinica', 'patologias', 'turnos', 'medicacion', 'internaciones', 'traslados', 'aut_urgentes', 'autorizaciones', 'afiliados', 'profesionales', 'prestaciones', 'prestadores', 'users'] as $t) {
            $db->table($t)->truncate();
        }

        $prestadores  = $this->seedPrestadores($db);
        $prestaciones = $this->seedPrestaciones($db);
        $profesionales = $this->seedProfesionales($db);
        $afiliados    = $this->seedAfiliados($db);
        $this->seedUsuarios($db);

        $this->seedAutorizaciones($db, $afiliados, $prestadores, $profesionales);
        $this->seedUrgentes($db, $afiliados, $prestadores);
        $this->seedTraslados($db, $afiliados);
        $this->seedInternaciones($db, $afiliados, $prestaciones);
        $this->seedMedicacion($db, $afiliados);
        $this->seedTurnos($db, $afiliados);
        $this->seedPatologias($db);
        $this->seedHistoriaClinica($db, $afiliados);

        $this->info('✓ Demo re-sembrada correctamente.');
        $this->table(['Usuario', 'Password'], [[implode(' / ', self::ROLES), self::DEMO_PASSWORD]]);

        return 0;
    }

    private function nombreCompleto(): string
    {
        return $this->el($this->apellidos) . ' ' . $this->el($this->nombres);
    }

    private function el(array $pool)
    {
        return $pool[array_rand($pool)];
    }

    private function fecha(int $diasAtras = 0): string
    {
        return now()->subDays($diasAtras)->format('d/m/Y');
    }

    private function seedPrestadores($db): array
    {
        $ids = [];
        foreach ($this->prestadoresFicticios as $nombre) {
            $ids[] = $db->table('prestadores')->insertGetId([
                'NOMBRE' => $nombre,
                'DIRECCION' => 'Av. ' . $this->el(['San Martín', 'Mitre', 'Roca', 'Corrientes']) . ' ' . rand(100, 3000),
                'LOCALIDAD' => $this->el($this->localidades),
                'TELEFONO' => '03764-' . rand(400000, 499999),
            ]);
        }
        return $ids;
    }

    private function seedPrestaciones($db): array
    {
        $codigos = [];
        foreach ($this->prestaciones as [$codigo, $detalle]) {
            $db->table('prestaciones')->insert(['CODIGO' => $codigo, 'DETALLE' => $detalle]);
            $codigos[] = $codigo;
        }
        return $codigos;
    }

    private function seedProfesionales($db): array
    {
        foreach ($this->profesionalesFicticios as $nombre) {
            $db->table('profesionales')->insert(['NOMBRE' => $nombre]);
        }
        return $this->profesionalesFicticios;
    }

    private function seedAfiliados($db): array
    {
        $afiliados = [];
        $baseDni = 30000000;

        for ($i = 0; $i < 50; $i++) {
            $esTitular = $i < 20; // primeros 20 son titulares, el resto adherentes de esos titulares
            $dni = (string) ($baseDni + $i);
            $dniTitular = $esTitular ? $dni : (string) ($baseDni + rand(0, 19));
            $estado = rand(1, 10) === 1 ? 'BAJA' : 'ACTIVO'; // ~10% de baja para ver ambos casos

            $db->table('afiliados')->insert([
                'SEXO' => $this->el(['M', 'F']),
                'NRO_DOC' => $dni,
                'APELLIDO_NOMBRE' => $this->nombreCompleto(),
                'CUIL' => "20{$dni}9",
                'CUIL_TITULAR' => "20{$dniTitular}9",
                'PARENTESCO' => $esTitular ? 'TITULAR' : $this->el(array_slice($this->parentescos, 1)),
                'DEPARTAMENTO' => $this->el($this->localidades),
                'DOMICILIO' => 'Calle ' . rand(100, 3000),
                'TELEFONO' => '03764-' . rand(400000, 499999),
                'CELULAR' => '3764' . rand(100000, 999999),
                'CELULAR2' => '',
                'TS_BEGIN' => $this->fecha(rand(200, 2000)),
                'FECHA_NACIMIENTO' => rand(1, 28) . '/' . rand(1, 12) . '/' . rand(1955, 2022),
                'FECHA_EDICION' => $this->fecha(),
                'EMAIL' => 'afiliado' . $i . '@demo.saludar.com.ar',
                'ESTADO_CIVIL' => $this->el(['Soltero/a', 'Casado/a', 'Divorciado/a']),
                'NACIONALIDAD' => 'ARGENTINA',
                'PROVINCIA' => 'MISIONES',
                'FECHA_ALTA' => $this->fecha(rand(200, 2000)),
                'PRESTACION' => 'PLAN BASICO',
                'ESTADO' => $estado,
            ]);

            $afiliados[] = ['NRO_DOC' => $dni, 'ESTADO' => $estado];
        }

        return $afiliados;
    }

    private function activos(array $afiliados): array
    {
        return array_values(array_filter($afiliados, fn ($a) => $a['ESTADO'] === 'ACTIVO'));
    }

    private function seedUsuarios($db): void
    {
        $hash = Hash::make(self::DEMO_PASSWORD);
        foreach (self::ROLES as $role) {
            $db->table('users')->insert([
                'username' => $role,
                'password' => $hash,
                'role' => $role,
                'APEYNOM' => 'Demo ' . ucfirst($role),
                'INICIALES' => strtoupper(substr($role, 0, 2)),
                'FIRST' => 'NO',
                'email' => "{$role}@demo.saludar.com.ar",
            ]);
        }
    }

    private function seedAutorizaciones($db, array $afiliados, array $prestadores, array $profesionales): void
    {
        $estados = ['FINALIZADO', 'FINALIZADO', 'FINALIZADO', 'AUTORIZADO', 'INVALIDADA', 'RECHAZADO', 'pendiente'];
        $activos = $this->activos($afiliados);

        for ($i = 0; $i < 40; $i++) {
            $af = $this->el($activos);
            $estado = $this->el($estados);
            [$codigo] = $this->el($this->prestaciones);

            $db->table('autorizaciones')->insert([
                'TITULO' => $codigo,
                'DESCRIPCION' => '',
                'NRO_DOC' => $af['NRO_DOC'],
                'FECHA_CARGA' => $this->fecha(rand(0, 90)) . ' 10:00:00',
                'FECHA_ORDEN' => $this->fecha(rand(0, 90)),
                'FECHA_VENCIMIENTO' => $this->fecha(rand(-30, 0)),
                'TIPO_GESTION' => $this->el(['NUEVA', 'RENOVACION', 'AMPLIACION']),
                'FECHA_AUTORIZADO' => $this->fecha(rand(0, 90)),
                'AUDITOR' => 'Demo Autorizaciones',
                'INICIALES' => 'DA',
                'ESTADO' => $estado,
                'USER_ID' => '1',
                'USERNAME' => 'autorizaciones',
                'ORIGEN' => '',
                'DESTINO' => 'DEPARTAMENTO_MEDICO',
                'PRESTADOR' => $this->el($this->prestadoresFicticios),
                'IMPRESO' => 'NO',
                'DIAGNOSTICO' => $this->el($this->diagnosticos),
                'PROFESIONAL' => $this->el($profesionales),
                'MOTIVO_RECHAZO' => in_array($estado, ['INVALIDADA', 'RECHAZADO']) ? 'Datos incompletos en la orden' : '',
                'USER_RECHAZO' => in_array($estado, ['INVALIDADA', 'RECHAZADO']) ? 'autorizaciones' : '',
                'ESPECIFICACION' => '',
                'ESPECIFICACION_PREST' => '',
                'OBSERVACIONES' => '',
                'URGENTE' => 'NO',
            ]);
        }
    }

    private function seedUrgentes($db, array $afiliados, array $prestadores): void
    {
        $activos = $this->activos($afiliados);
        for ($i = 0; $i < 10; $i++) {
            $af = $this->el($activos);
            $estado = $this->el(['FINALIZADO', 'FINALIZADO', 'INVALIDADA']);

            $db->table('aut_urgentes')->insert([
                'TITULO' => $this->el(['LAB', 'RX', 'ECO', 'IC']),
                'DESCRIPCION' => '',
                'NRO_DOC' => $af['NRO_DOC'],
                'APELLIDO_NOMBRE' => '',
                'FECHA_CARGA' => $this->fecha(rand(0, 30)) . ' 12:00',
                'FECHA_ORDEN' => $this->fecha(rand(0, 30)),
                'FECHA_VENCIMIENTO' => $this->fecha(rand(-30, 0)),
                'TIPO_GESTION' => 'URGENTE',
                'FECHA_AUTORIZADO' => $this->fecha(rand(0, 30)),
                'AUDITOR' => 'Demo Auditoria',
                'INICIALES' => 'DA',
                'ESTADO' => $estado,
                'USER_ID' => '1',
                'USERNAME' => 'auditoria',
                'ORIGEN' => '',
                'DESTINO' => 'DEPARTAMENTO_MEDICO',
                'PRESTADOR' => $this->el($this->prestadoresFicticios),
                'IMPRESO' => 'NO',
                'DIAGNOSTICO' => $this->el($this->diagnosticos),
                'PROFESIONAL' => $this->el($this->profesionalesFicticios),
                'MOTIVO_RECHAZO' => $estado === 'INVALIDADA' ? 'Cargada por error' : '',
                'USER_RECHAZO' => $estado === 'INVALIDADA' ? 'auditoria' : '',
                'ESPECIFICACION' => '',
                'ESPECIFICACION_PREST' => '',
                'OBSERVACIONES' => '',
                'URGENTE' => 'SI',
            ]);
        }
    }

    private function seedTraslados($db, array $afiliados): void
    {
        $activos = $this->activos($afiliados);
        for ($i = 0; $i < 15; $i++) {
            $af = $this->el($activos);

            $db->table('traslados')->insert([
                'tamanio' => 0, 'tipo' => 'TRASLADO', 'nombre_archivo' => 'orden.pdf',
                'EMPRESA_SOLICITANTE' => 'Obra Social Test', 'SOLICITANTE' => 'Demo Autorizaciones',
                'OBRA_SOCIAL' => 'TEST',
                'APEYNOM' => $this->nombreCompleto(), 'NRO_DOC' => $af['NRO_DOC'],
                'PISO' => (string) rand(1, 6), 'HABITACION' => (string) rand(101, 620), 'CAMA' => $this->el(['A', 'B']),
                'TIPO_AMBULANCIA' => $this->el(['BASICA', 'MEDICALIZADA', 'UTI MOVIL']),
                'MOTIVO_TRASLADO' => 'Derivación para estudio', 'DIAGNOSTICO' => $this->el($this->diagnosticos),
                'CON_ESPERA' => $this->el(['SI', 'NO']), 'CON_RETORNO' => $this->el(['SI', 'NO']), 'CAMILLA' => $this->el(['SI', 'NO']),
                'DESDE' => $this->el($this->prestadoresFicticios), 'DESDE_LOCALIDAD' => $this->el($this->localidades),
                'HASTA' => $this->el($this->prestadoresFicticios), 'HASTA_LOCALIDAD' => $this->el($this->localidades),
                'FECHA_TRASLADO' => $this->fecha(rand(0, 30)), 'HORA_DESTINO' => rand(8, 18) . ':00',
                'MEDICO_SOLICITANTE' => $this->el($this->profesionalesFicticios), 'MEDICO_RECEPTOR' => $this->el($this->profesionalesFicticios),
                'OBSERVACIONES' => '', 'FECHA_ORDEN' => $this->fecha(rand(0, 30)),
                'USER_ID' => '1', 'USERNAME' => 'autorizaciones', 'ESTADO' => 'AUTORIZADO',
                'FECHA_AUTORIZADO' => $this->fecha(rand(0, 30)), 'AUDITOR' => 'Demo Autorizaciones', 'INICIALES' => 'DA',
                'ESPECIFICAR_AMB' => '', 'MOTIVO_RECHAZO' => '',
            ]);
        }
    }

    private function seedInternaciones($db, array $afiliados, array $prestaciones): void
    {
        $activos = $this->activos($afiliados);
        for ($i = 0; $i < 10; $i++) {
            $af = $this->el($activos);
            $db->table('internaciones')->insert([
                'NRO_DOC' => $af['NRO_DOC'],
                'PRESTACION' => $this->el($this->prestadoresFicticios),
                'OBSERVACIONES' => $this->el($this->diagnosticos),
            ]);
        }
    }

    private function seedMedicacion($db, array $afiliados): void
    {
        $activos = $this->activos($afiliados);
        for ($i = 0; $i < 10; $i++) {
            $af = $this->el($activos);
            $estado = $this->el(['PENDIENTE', 'AUTORIZADO']);
            $db->table('medicacion')->insert([
                'NRO_DOC' => $af['NRO_DOC'],
                'FECHA_ORDEN' => $this->fecha(rand(0, 30)),
                'LOCALIDAD' => $this->el($this->localidades),
                'ESTADO' => $estado,
                'FECHA_CARGA' => $this->fecha(rand(0, 30)),
                'FECHA_AUTORIZADO' => $estado === 'AUTORIZADO' ? $this->fecha(rand(0, 30)) : '',
            ]);
        }
    }

    private function seedTurnos($db, array $afiliados): void
    {
        $activos = $this->activos($afiliados);
        for ($i = 0; $i < 10; $i++) {
            $af = $this->el($activos);
            $db->table('turnos')->insert([
                'nro_doc' => $af['NRO_DOC'],
                'practica' => $this->el(['Kinesiología', 'Fonoaudiología', 'Psicología', 'Control clínico']),
                'profesional' => $this->el($this->profesionalesFicticios),
                'dia' => now()->addDays(rand(1, 30))->format('Y-m-d'),
                'hora' => rand(8, 18) . ':00',
                'username' => 'autorizaciones', 'user_id' => '1',
                'descripcion' => '', 'email' => "afiliado{$i}@demo.saludar.com.ar",
                'ESTADO' => $this->el(['pendiente', 'FINALIZADO']),
                'FECHA_CARGA' => $this->fecha(rand(0, 30)) . ' 09:00:00',
            ]);
        }
    }

    private function seedPatologias($db): void
    {
        for ($i = 0; $i < 10; $i++) {
            $db->table('patologias')->insert([
                'fecha_nacimiento' => rand(1, 28) . '/' . rand(1, 12) . '/' . rand(1955, 2022),
                'sexo' => $this->el(['M', 'F']),
                'edad' => rand(5, 85),
                'localidad' => $this->el($this->localidades),
                'provincia' => 'MISIONES',
                'fecha_cronicidad' => $this->fecha(rand(100, 1500)),
                'patologia' => $this->el(['Diabetes tipo 2', 'Hipertensión arterial', 'Hipotiroidismo', 'Asma', 'EPOC']),
                'medicamentos' => $this->el(['Metformina', 'Losartán', 'Levotiroxina', 'Salbutamol']),
                'presentacion' => $this->el(['Comprimidos', 'Inyectable', 'Inhalador']),
                'fecha_receta' => $this->fecha(rand(0, 60)),
            ]);
        }
    }

    private function seedHistoriaClinica($db, array $afiliados): void
    {
        $activos = $this->activos($afiliados);
        for ($i = 0; $i < 10; $i++) {
            $af = $this->el($activos);
            $db->table('historia_clinica')->insert([
                'NRO_DOC' => $af['NRO_DOC'],
                'OBSERVACIONES' => $this->el($this->diagnosticos),
                'FECHA_CARGA' => $this->fecha(rand(0, 90)) . ' 11:00:00',
                'USER_ID' => 'Demo Comun',
            ]);
        }
    }
}

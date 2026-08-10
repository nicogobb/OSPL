<?php

namespace App\Console\Commands;

use App\Models\Prospecto;
use Illuminate\Console\Command;

class ImportarProspectos extends Command
{
    protected $signature   = 'prospectos:importar {csv : Ruta al prospectos_obras_sociales.csv generado por la herramienta de research}';
    protected $description = 'Importa/actualiza el CSV de prospección de obras sociales (ver ~/Desktop/prospeccion-obras-sociales) en la tabla prospectos, sin pisar el seguimiento manual (estado/notas) de los que ya existen';

    public function handle(): int
    {
        $path = $this->argument('csv');
        if (!is_readable($path)) {
            $this->error("No se puede leer el archivo: {$path}");
            return 1;
        }

        $handle = fopen($path, 'r');
        $header = fgetcsv($handle);
        $creados = 0;
        $actualizados = 0;

        while (($fila = fgetcsv($handle)) !== false) {
            $datos = array_combine($header, $fila);

            $prospecto = Prospecto::updateOrCreate(
                ['fuente_id' => $datos['fuente_id']],
                [
                    'fuente'    => $datos['fuente'],
                    'nombre'    => $datos['nombre'],
                    'provincia' => $datos['provincia'],
                    'localidad' => $datos['localidad'],
                    'telefono'  => $datos['telefono'],
                    'email'     => $datos['email'],
                    'web'       => $datos['web_declarada'],
                    'prioridad' => $datos['prioridad'],
                    'motivo'    => $datos['motivo'],
                    // estado/notas/contactado_at NO se tocan acá — son seguimiento manual del
                    // superadmin, no datos de la fuente. updateOrCreate solo los setea al crear
                    // (default del modelo/migración), nunca los pisa en una reimportación.
                ]
            );

            $prospecto->wasRecentlyCreated ? $creados++ : $actualizados++;
        }
        fclose($handle);

        $this->info("Importados: {$creados} nuevos, {$actualizados} actualizados.");
        return 0;
    }
}

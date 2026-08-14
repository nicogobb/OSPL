<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class MonitorearSistema extends Command
{
    protected $signature   = 'monitor:check';
    protected $description = 'Chequea salud del sitio (HTTP, disco, SSL, errores nuevos en el log) y avisa por mail si algo esta mal';

    private const STATE_FILE     = 'monitor/estado.json';
    private const URL            = 'https://saludar.com.ar';
    private const DISK_LIMIT_PCT = 85;
    private const SSL_DIAS_MIN   = 14;
    private const COOLDOWN_MIN   = 60; // no repetir la misma alerta antes de esto

    public function handle(): int
    {
        $estado = $this->cargarEstado();
        $ahora  = now();
        $alertas = [];

        // --- HTTP ---
        try {
            $resp = Http::timeout(10)->get(self::URL);
            $httpOk = $resp->successful();
        } catch (\Throwable $e) {
            $httpOk = false;
        }

        if (!$httpOk) {
            if ($this->debeAlertar($estado, 'http', $ahora)) {
                $alertas[] = "El sitio (" . self::URL . ") no responde OK.";
                $estado['http']['last_alert'] = $ahora->toIso8601String();
            }
        } elseif (($estado['http']['down'] ?? false) === true) {
            $alertas[] = "El sitio (" . self::URL . ") volvio a responder OK.";
        }
        $estado['http']['down'] = !$httpOk;

        // --- Disco ---
        $free  = disk_free_space('/');
        $total = disk_total_space('/');
        $usoPct = $total ? round((1 - $free / $total) * 100, 1) : 0;

        if ($usoPct >= self::DISK_LIMIT_PCT) {
            if ($this->debeAlertar($estado, 'disco', $ahora)) {
                $alertas[] = "Disco al {$usoPct}% (limite " . self::DISK_LIMIT_PCT . "%).";
                $estado['disco']['last_alert'] = $ahora->toIso8601String();
            }
        }

        // --- SSL ---
        $diasSsl = $this->diasHastaVencerSsl();
        if ($diasSsl !== null && $diasSsl < self::SSL_DIAS_MIN) {
            if ($this->debeAlertar($estado, 'ssl', $ahora)) {
                $alertas[] = "Certificado SSL vence en {$diasSsl} dias.";
                $estado['ssl']['last_alert'] = $ahora->toIso8601String();
            }
        }

        // --- Errores nuevos en el log de Laravel ---
        $nuevosErrores = $this->buscarErroresNuevos($estado);
        if ($nuevosErrores) {
            $alertas[] = "Errores nuevos en el log:\n" . implode("\n", $nuevosErrores);
        }

        $this->guardarEstado($estado);

        if ($alertas) {
            $this->enviarAlerta($alertas);
            $this->warn(implode(' | ', $alertas));
        } else {
            $this->info('Todo OK.');
        }

        return 0;
    }

    private function debeAlertar(array $estado, string $clave, \Illuminate\Support\Carbon $ahora): bool
    {
        $last = $estado[$clave]['last_alert'] ?? null;
        if (!$last) {
            return true;
        }
        return $ahora->diffInMinutes(\Illuminate\Support\Carbon::parse($last)) >= self::COOLDOWN_MIN;
    }

    private function diasHastaVencerSsl(): ?int
    {
        $host = parse_url(self::URL, PHP_URL_HOST);
        $ctx  = stream_context_create(['ssl' => ['capture_peer_cert' => true, 'verify_peer' => false, 'verify_peer_name' => false]]);
        $client = @stream_socket_client("ssl://{$host}:443", $errno, $errstr, 10, STREAM_CLIENT_CONNECT, $ctx);
        if (!$client) {
            return null;
        }
        $params = stream_context_get_params($client);
        $cert   = $params['options']['ssl']['peer_certificate'] ?? null;
        fclose($client);
        if (!$cert) {
            return null;
        }
        $info = openssl_x509_parse($cert);
        if (!isset($info['validTo_time_t'])) {
            return null;
        }
        return (int) floor(($info['validTo_time_t'] - time()) / 86400);
    }

    private function buscarErroresNuevos(array &$estado): array
    {
        // Con LOG_CHANNEL=daily (producción) el archivo es laravel-YYYY-MM-DD.log; con
        // single/stack (local) es laravel.log a secas — antes esto asumía el nombre fijo y con
        // "daily" configurado nunca encontraba el archivo, así que este chequeo nunca corrió.
        $logPath = storage_path('logs/laravel-' . now()->format('Y-m-d') . '.log');
        if (!file_exists($logPath)) {
            $logPath = storage_path('logs/laravel.log');
        }
        if (!file_exists($logPath)) {
            return [];
        }

        $tamanioActual = filesize($logPath);
        $mismoArchivo  = ($estado['log']['path'] ?? null) === $logPath;
        $ultimaPos     = $mismoArchivo ? ($estado['log']['pos'] ?? 0) : 0;

        // El log roto/truncado (mas chico que la ultima posicion) -> arrancar de cero
        if ($tamanioActual < $ultimaPos) {
            $ultimaPos = 0;
        }

        $errores = [];
        if ($tamanioActual > $ultimaPos) {
            $handle = fopen($logPath, 'r');
            fseek($handle, $ultimaPos);
            while (($linea = fgets($handle)) !== false) {
                if (preg_match('/\.(ERROR|CRITICAL|EMERGENCY|ALERT):/', $linea)) {
                    $errores[] = trim(mb_substr($linea, 0, 300));
                }
            }
            fclose($handle);
        }

        $estado['log']['path'] = $logPath;
        $estado['log']['pos']  = $tamanioActual;

        // Evitar mails gigantes si hay una tormenta de errores
        return array_slice($errores, 0, 10);
    }

    private function cargarEstado(): array
    {
        if (!Storage::disk('local')->exists(self::STATE_FILE)) {
            return [];
        }
        return json_decode(Storage::disk('local')->get(self::STATE_FILE), true) ?: [];
    }

    private function guardarEstado(array $estado): void
    {
        Storage::disk('local')->put(self::STATE_FILE, json_encode($estado));
    }

    private function enviarAlerta(array $alertas): void
    {
        $destino = config('mail.monitor_to') ?: config('mail.from.address');
        if (!$destino) {
            return;
        }

        $cuerpo = "Monitoreo de SaludAR (" . self::URL . "):\n\n" . implode("\n\n", $alertas);

        Mail::raw($cuerpo, function ($message) use ($destino) {
            $message->to($destino)->subject('[SaludAR] Alerta de monitoreo');
        });
    }
}

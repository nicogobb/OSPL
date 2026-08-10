<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArchivoController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Autorizaciones;
use App\Http\Controllers\Auditoria;
use App\Http\Controllers\SaludMental;
use App\Http\Controllers\Liquidaciones;
use App\Http\Controllers\Recupero;
use App\Http\Controllers\Liquidaciones\AutorizacionController as LiqAutorizacionController;
use App\Http\Controllers\Liquidaciones\TrasladoController as LiqTrasladoController;
use App\Http\Controllers\Liquidaciones\InternacionController as LiqInternacionController;
use App\Http\Controllers\Liquidaciones\MedicacionController as LiqMedicacionController;
use App\Http\Controllers\Liquidaciones\AfiliadoController as LiqAfiliadoController;
use App\Http\Controllers\Liquidaciones\PadronController as LiqPadronController;
use App\Http\Controllers\Recupero\InternacionController as RecInternacionController;
use App\Http\Controllers\Recupero\AfiliadoController as RecAfiliadoController;
use App\Http\Controllers\Recupero\AutorizacionController as RecAutorizacionController;
use App\Http\Controllers\Comun;
use App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\WebhookController;

// Login / logout
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Cambio de contraseña primer login
Route::middleware('auth')->group(function () {
    Route::get('/cambiar-contrasena', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/cambiar-contrasena', [AuthController::class, 'changePassword'])->name('password.change.post');
});

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/home', [Admin\HomeController::class, 'index'])->name('home');

    // Gestión de usuarios
    Route::get('/usuarios', [Admin\UsuarioController::class, 'index'])->name('usuarios');
    Route::get('/usuarios/crear', [Admin\UsuarioController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [Admin\UsuarioController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{id}/editar', [Admin\UsuarioController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{id}', [Admin\UsuarioController::class, 'update'])->name('usuarios.update');
    Route::post('/usuarios/{id}/reset-password', [Admin\UsuarioController::class, 'resetPassword'])->name('usuarios.reset-password');
    Route::delete('/usuarios/{id}', [Admin\UsuarioController::class, 'destroy'])->name('usuarios.destroy');
    Route::get('/afiliados', [Admin\AfiliadoController::class, 'index'])->name('afiliados');
    Route::get('/afiliados/sync', [Admin\AfiliadoSyncController::class, 'index'])->name('afiliados.sync');
    Route::post('/afiliados/sync/preview', [Admin\AfiliadoSyncController::class, 'preview'])->name('afiliados.sync.preview');
    Route::post('/afiliados/sync/apply', [Admin\AfiliadoSyncController::class, 'apply'])->name('afiliados.sync.apply');
    Route::get('/afiliados/{id}', [Admin\AfiliadoController::class, 'show'])->name('afiliados.show');
    Route::get('/afiliados/{id}/editar', [Admin\AfiliadoController::class, 'edit'])->name('afiliados.edit');
    Route::put('/afiliados/{id}', [Admin\AfiliadoController::class, 'update'])->name('afiliados.update');
    Route::post('/afiliados/{id}/baja', [Admin\AfiliadoController::class, 'darDeBaja'])->name('afiliados.baja');
    Route::post('/afiliados/{id}/reactivar', [Admin\AfiliadoController::class, 'reactivar'])->name('afiliados.reactivar');
    Route::get('/afiliados/{id}/hc', [Admin\AfiliadoController::class, 'hc'])->name('afiliados.hc');
    Route::post('/afiliados/{id}/hc', [Admin\AfiliadoController::class, 'hcStore'])->name('afiliados.hc.store');
    Route::get('/autorizaciones', [Admin\AutorizacionController::class, 'index'])->name('autorizaciones');
    Route::get('/autorizaciones/data', [Admin\AutorizacionController::class, 'data'])->name('autorizaciones.data');
    Route::get('/autorizaciones/{id}', [Admin\AutorizacionController::class, 'show'])->name('autorizaciones.show');
    Route::post('/autorizaciones/{id}/invalidar', [Admin\AutorizacionController::class, 'invalidar'])->name('autorizaciones.invalidar');
});

// Autorizaciones
Route::middleware(['auth', 'role:autorizaciones', 'module:autorizaciones'])->prefix('autorizaciones')->name('autorizaciones.')->group(function () {
    Route::get('/home', [Autorizaciones\HomeController::class, 'index'])->name('home');
    Route::get('/afiliados', [Autorizaciones\AfiliadoController::class, 'index'])->name('afiliados');
    Route::get('/afiliados/{nro_doc}', [Autorizaciones\AfiliadoController::class, 'show'])->name('afiliados.show');
    Route::get('/nueva', [Autorizaciones\AutorizacionController::class, 'create'])->name('nueva');
    Route::post('/nueva', [Autorizaciones\AutorizacionController::class, 'store'])->name('nueva.store');
    // Declaradas antes de /{id} para que no las capture como un ID de autorización
    Route::get('/traslados', [Autorizaciones\TrasladoController::class, 'index'])->name('traslados');
    Route::get('/traslados/nuevo', [Autorizaciones\TrasladoController::class, 'create'])->name('traslados.nueva');
    Route::post('/traslados', [Autorizaciones\TrasladoController::class, 'store'])->name('traslados.store');
    Route::get('/traslados/{id}', [Autorizaciones\TrasladoController::class, 'show'])->name('traslados.show');
    Route::get('/internaciones', [Autorizaciones\InternacionController::class, 'create'])->name('internaciones');
    Route::post('/internaciones', [Autorizaciones\InternacionController::class, 'store'])->name('internaciones.store');
    Route::get('/medicacion', [Autorizaciones\MedicacionController::class, 'index'])->name('medicacion');
    Route::get('/medicacion/nueva', [Autorizaciones\MedicacionController::class, 'create'])->name('medicacion.nueva');
    Route::post('/medicacion', [Autorizaciones\MedicacionController::class, 'store'])->name('medicacion.store');
    Route::post('/medicacion/{id}/finalizar', [Autorizaciones\MedicacionController::class, 'finalizar'])->name('medicacion.finalizar');
    Route::get('/turnos', [Autorizaciones\TurnoController::class, 'index'])->name('turnos');
    Route::get('/turnos/nuevo', [Autorizaciones\TurnoController::class, 'create'])->name('turnos.nuevo');
    Route::post('/turnos', [Autorizaciones\TurnoController::class, 'store'])->name('turnos.store');
    Route::post('/turnos/{id}/finalizar', [Autorizaciones\TurnoController::class, 'finalizar'])->name('turnos.finalizar');
    Route::get('/patologias', [Autorizaciones\PatologiaController::class, 'index'])->name('patologias');
    Route::get('/patologias/nueva', [Autorizaciones\PatologiaController::class, 'create'])->name('patologias.nueva');
    Route::post('/patologias', [Autorizaciones\PatologiaController::class, 'store'])->name('patologias.store');
    Route::get('/{id}', [Autorizaciones\AutorizacionController::class, 'show'])->name('show');
    Route::get('/{id}/editar', [Autorizaciones\AutorizacionController::class, 'edit'])->name('edit');
    Route::put('/{id}', [Autorizaciones\AutorizacionController::class, 'update'])->name('update');
    Route::post('/{id}/invalidar', [Autorizaciones\AutorizacionController::class, 'invalidar'])->name('invalidar');
    Route::post('/{id}/derivar', [Autorizaciones\AutorizacionController::class, 'derivar'])->name('derivar');
});

// Auditoria
Route::middleware(['auth', 'role:auditoria', 'module:auditoria'])->prefix('auditoria')->name('auditoria.')->group(function () {
    Route::get('/home', [Auditoria\HomeController::class, 'index'])->name('home');
    Route::get('/urgentes', [Auditoria\AutUrgenteController::class, 'index'])->name('urgentes');
    Route::get('/urgentes/nueva', [Auditoria\AutUrgenteController::class, 'create'])->name('urgentes.nueva');
    Route::post('/urgentes', [Auditoria\AutUrgenteController::class, 'store'])->name('urgentes.store');
    Route::get('/urgentes/{id}', [Auditoria\AutUrgenteController::class, 'show'])->name('urgentes.show');
    Route::get('/urgentes/{id}/editar', [Auditoria\AutUrgenteController::class, 'edit'])->name('urgentes.edit');
    Route::put('/urgentes/{id}', [Auditoria\AutUrgenteController::class, 'update'])->name('urgentes.update');
    Route::post('/urgentes/{id}/invalidar', [Auditoria\AutUrgenteController::class, 'invalidar'])->name('urgentes.invalidar');

    // Autorizaciones comunes (no urgentes) pendientes de revisión — separado de "urgentes" arriba.
    Route::get('/autorizaciones', [Auditoria\AutorizacionController::class, 'index'])->name('autorizaciones');
    Route::get('/autorizaciones/{id}', [Auditoria\AutorizacionController::class, 'show'])->name('autorizaciones.show');
    Route::post('/autorizaciones/{id}/aprobar', [Auditoria\AutorizacionController::class, 'aprobar'])->name('autorizaciones.aprobar');
    Route::post('/autorizaciones/{id}/invalidar', [Auditoria\AutorizacionController::class, 'invalidar'])->name('autorizaciones.invalidar');

    Route::get('/afiliados', [Auditoria\AfiliadoController::class, 'index'])->name('afiliados');
    Route::get('/afiliados/{nro_doc}', [Auditoria\AfiliadoController::class, 'show'])->name('afiliados.show');
    Route::get('/afiliados/{nro_doc}/editar', [Auditoria\AfiliadoController::class, 'edit'])->name('afiliados.edit');
    Route::put('/afiliados/{nro_doc}', [Auditoria\AfiliadoController::class, 'update'])->name('afiliados.update');
    Route::get('/afiliados/{nro_doc}/hc', [Auditoria\AfiliadoController::class, 'hc'])->name('afiliados.hc');
    Route::post('/afiliados/{nro_doc}/hc', [Auditoria\AfiliadoController::class, 'hcStore'])->name('afiliados.hc.store');
});

// Salud Mental
Route::middleware(['auth', 'role:saludmental', 'module:saludmental'])->prefix('saludmental')->name('saludmental.')->group(function () {
    Route::get('/home', [SaludMental\HomeController::class, 'index'])->name('home');
    Route::get('/afiliados', [SaludMental\AfiliadoController::class, 'index'])->name('afiliados');
    Route::get('/afiliados/{nro_doc}', [SaludMental\AfiliadoController::class, 'show'])->name('afiliados.show');
    Route::get('/autorizaciones', [SaludMental\AutorizacionController::class, 'index'])->name('autorizaciones');
    Route::get('/autorizaciones/{id}', [SaludMental\AutorizacionController::class, 'show'])->name('autorizaciones.show');
    Route::get('/autorizaciones/{id}/editar', [SaludMental\AutorizacionController::class, 'edit'])->name('autorizaciones.edit');
    Route::put('/autorizaciones/{id}', [SaludMental\AutorizacionController::class, 'update'])->name('autorizaciones.update');
    Route::post('/autorizaciones/{id}/invalidar', [SaludMental\AutorizacionController::class, 'invalidar'])->name('autorizaciones.invalidar');
    Route::get('/evolucion/{nro_doc}', [SaludMental\EvolucionController::class, 'index'])->name('evolucion');
    Route::post('/evolucion', [SaludMental\EvolucionController::class, 'store'])->name('evolucion.store');
    Route::get('/hc/{nro_doc}', [SaludMental\HcController::class, 'index'])->name('hc');
});

// Liquidaciones
Route::middleware(['auth', 'role:liquidaciones', 'module:liquidaciones'])->prefix('liquidaciones')->name('liquidaciones.')->group(function () {
    Route::get('/home', [Liquidaciones\HomeController::class, 'index'])->name('home');
    Route::get('/autorizaciones', [LiqAutorizacionController::class, 'index'])->name('autorizaciones');
    Route::get('/autorizaciones/data', [LiqAutorizacionController::class, 'data'])->name('autorizaciones.data');
    Route::get('/autorizaciones/{id}', [LiqAutorizacionController::class, 'show'])->name('autorizaciones.show');
    Route::post('/autorizaciones/{id}/invalidar', [LiqAutorizacionController::class, 'invalidar'])->name('autorizaciones.invalidar');
    Route::get('/traslados', [LiqTrasladoController::class, 'index'])->name('traslados');
    Route::get('/internaciones', [LiqInternacionController::class, 'index'])->name('internaciones');
    Route::get('/internaciones/data', [LiqInternacionController::class, 'data'])->name('internaciones.data');
    Route::get('/medicacion', [LiqMedicacionController::class, 'index'])->name('medicacion');
    Route::get('/afiliados', [LiqAfiliadoController::class, 'index'])->name('afiliados');
    Route::get('/afiliados/{nro_doc}', [LiqAfiliadoController::class, 'show'])->name('afiliados.show');
    Route::get('/afiliados/{nro_doc}/hc', [LiqAfiliadoController::class, 'hc'])->name('afiliados.hc');
    Route::get('/padron', [LiqPadronController::class, 'buscar'])->name('padron');
});

// Recupero
Route::middleware(['auth', 'role:recupero', 'module:recupero'])->prefix('recupero')->name('recupero.')->group(function () {
    Route::get('/home', [Recupero\HomeController::class, 'index'])->name('home');
    Route::get('/internaciones', [RecInternacionController::class, 'index'])->name('internaciones');
    Route::get('/internaciones/data', [RecInternacionController::class, 'data'])->name('internaciones.data');
    Route::get('/internaciones/{id}', [RecInternacionController::class, 'show'])->name('internaciones.show');
    Route::get('/afiliados', [RecAfiliadoController::class, 'index'])->name('afiliados');
    Route::get('/afiliados/{nro_doc}', [RecAfiliadoController::class, 'show'])->name('afiliados.show');
    Route::get('/afiliados/{nro_doc}/hc', [RecAfiliadoController::class, 'hc'])->name('afiliados.hc');
    Route::post('/autorizaciones/{id}/invalidar', [RecAutorizacionController::class, 'invalidar'])->name('autorizaciones.invalidar');
});

// Comun (portal afiliado)
Route::middleware(['auth', 'role:comun', 'module:comun'])->prefix('comun')->name('comun.')->group(function () {
    Route::get('/home', [Comun\HomeController::class, 'index'])->name('home');
    Route::get('/afiliados', [Comun\AfiliadoController::class, 'index'])->name('afiliados.index');
    Route::get('/afiliados/{cuil_titular}', [Comun\AfiliadoController::class, 'show'])->name('afiliados.show');
    Route::get('/afiliados/{nro_doc}/autorizaciones', [Comun\AfiliadoController::class, 'autorizaciones'])->name('afiliados.autorizaciones');
    Route::get('/afiliados/{nro_doc}/hc', [Comun\AfiliadoController::class, 'hc'])->name('afiliados.hc');
    Route::post('/hc', [Comun\AfiliadoController::class, 'hcStore'])->name('hc.store');
    Route::match(['get','post'], '/verificar', [Comun\AfiliadoController::class, 'verificar'])->name('verificar');
});

// API búsqueda de afiliados (compartida entre módulos)
Route::middleware('auth')->get('/api/afiliados/buscar', function (\Illuminate\Http\Request $request) {
    $termino = $request->get('q', '');
    if (strlen($termino) < 2) return response()->json([]);
    return \App\Models\Afiliado::buscar($termino)->limit(20)->get(['NRO_DOC', 'APELLIDO_NOMBRE', 'CUIL', 'CUIL_TITULAR', 'PRESTACION', 'ESTADO']);
})->name('api.afiliados.buscar');

// Archivos (descarga/upload/eliminar — protegido por auth)
Route::middleware('auth')->group(function () {
    Route::get('/archivos/download', [ArchivoController::class, 'download'])->name('archivos.download');
    Route::delete('/archivos', [ArchivoController::class, 'destroy'])->name('archivos.destroy');
    Route::post('/archivos/upload/{id}/{tipo?}', [ArchivoController::class, 'upload'])->name('archivos.upload');
});

// PDFs (protegido por auth)
Route::middleware('auth')->group(function () {
    Route::get('/pdf/autorizacion/{id}', [PdfController::class, 'autorizacion'])->name('pdf.autorizacion');
    Route::get('/pdf/urgente/{id}', [PdfController::class, 'urgente'])->name('pdf.urgente');
    Route::get('/pdf/traslado/{id}', [PdfController::class, 'traslado'])->name('pdf.traslado');
});

// Webhooks de facturación (MercadoPago / TusFacturas) — pegan contra el dominio raíz, sin
// subdominio de tenant, y no mandan token CSRF (ver exención en bootstrap/app.php).
Route::prefix('webhooks')->name('webhooks.')->group(function () {
    Route::post('/mercadopago', [WebhookController::class, 'mercadopago'])->name('mercadopago');
    Route::post('/tusfacturas', [WebhookController::class, 'tusfacturas'])->name('tusfacturas');
});

// Super-admin (panel del desarrollador — autenticación propia, sin tenant middleware)
Route::prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/login', [SuperAdmin\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [SuperAdmin\AuthController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
    Route::post('/logout', [SuperAdmin\AuthController::class, 'logout'])->name('logout');

    Route::middleware('superadmin')->group(function () {
        Route::get('/', [SuperAdmin\DashboardController::class, 'index'])->name('home');
        Route::get('/tenants', [SuperAdmin\TenantController::class, 'index'])->name('tenants');
        Route::get('/tenants/nuevo', [SuperAdmin\TenantController::class, 'create'])->name('tenants.create');
        Route::post('/tenants', [SuperAdmin\TenantController::class, 'store'])->name('tenants.store');
        Route::get('/tenants/{tenant}', [SuperAdmin\TenantController::class, 'show'])->name('tenants.show');
        Route::get('/tenants/{tenant}/editar', [SuperAdmin\TenantController::class, 'edit'])->name('tenants.edit');
        Route::put('/tenants/{tenant}', [SuperAdmin\TenantController::class, 'update'])->name('tenants.update');
        Route::delete('/tenants/{tenant}', [SuperAdmin\TenantController::class, 'destroy'])->name('tenants.destroy');

        Route::get('/convenios', [SuperAdmin\ConvenioController::class, 'index'])->name('convenios');
        Route::post('/convenios', [SuperAdmin\ConvenioController::class, 'store'])->name('convenios.store');
        Route::patch('/convenios/{convenio}/toggle', [SuperAdmin\ConvenioController::class, 'toggle'])->name('convenios.toggle');
        Route::delete('/convenios/{convenio}', [SuperAdmin\ConvenioController::class, 'destroy'])->name('convenios.destroy');

        Route::get('/suscripciones', [SuperAdmin\SubscriptionController::class, 'index'])->name('subscriptions');
        Route::post('/suscripciones/{tenant}', [SuperAdmin\SubscriptionController::class, 'store'])->name('subscriptions.store');

        Route::get('/prospectos', [SuperAdmin\ProspectoController::class, 'index'])->name('prospectos');
        Route::patch('/prospectos/{prospecto}', [SuperAdmin\ProspectoController::class, 'update'])->name('prospectos.update');
        Route::post('/prospectos/{prospecto}/contactar', [SuperAdmin\ProspectoController::class, 'contactar'])->name('prospectos.contactar');

        Route::get('/visitas', [SuperAdmin\VisitaController::class, 'index'])->name('visitas');
    });
});

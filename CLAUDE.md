# CLAUDE.md — Zenda (plataforma SaaS)

## Descripción del proyecto
**Zenda** es una plataforma SaaS multi-tenant para gestión de obras sociales. Cada cliente accede por subdominio (`ospl.zenda.com.ar`), con su propia base de datos MySQL. El código base es único; las diferencias entre clientes se manejan por configuración JSON en la tabla `tenants`.

El primer (y único) cliente actual es **OSPL** (Obra Social del Personal Ladrillero): migración de su sistema legacy PHP procedural a Laravel 13.

## Stack
- Laravel 13 + PHP 8.5
- MySQL (base de datos `OSPL` existente)
- Blade + Bootstrap 4.6
- DataTables 1.13
- phpoffice/phpspreadsheet ^5.8 (importación de Excel)

## Configuración PHP local (desarrollo)
Archivo: `/usr/local/etc/php/8.5/php.ini`

| Directiva | Valor |
|---|---|
| `memory_limit` | 512M |
| `upload_max_filesize` | 25M |
| `post_max_size` | 30M |

PhpSpreadsheet necesita memoria elevada para procesar archivos .xlsx/.xls grandes. El `AfiliadoSyncController` fuerza `ini_set('memory_limit', '512M')` como respaldo.

## Base de datos
- Host: localhost:3306 (root, sin password)
- DB: `OSPL` (25 tablas, datos de producción del sistema anterior)
- Las tablas ya existen — NO correr `php artisan migrate` sobre todas las migraciones, ya que las tablas del dominio existen.
- Solo se crearon las tablas de sistema de Laravel: `cache`, `jobs`, `sessions`, `migrations`
- Migraciones de dominio aplicadas con `--path=database/migrations/<archivo>`

## Autenticación
- Login por `username` (no email)
- Passwords legacy en MD5 → se manejan en `app/Auth/Md5UserProvider.php`
- El provider custom está registrado como `md5-eloquent` en `AppServiceProvider`
- `FIRST = 'SI'` significa primer login (forzar cambio de contraseña)
- `FIRST = 'NO'` significa usuario normal

## Roles y módulos
| Role | Prefijo URL | Home route |
|---|---|---|
| admin | /admin/ | admin.home |
| autorizaciones | /autorizaciones/ | autorizaciones.home |
| auditoria | /auditoria/ | auditoria.home |
| saludmental | /saludmental/ | saludmental.home |
| liquidaciones | /liquidaciones/ | liquidaciones.home |
| recupero | /recupero/ | recupero.home |
| comun | /comun/ | comun.home |

El middleware `role` (CheckRole) valida el acceso por rol.

## Email (SMTP)
- Host: smtp.hostinger.com:465 (SSL)
- From: contacto@zenda-ospl.com
- Routing por campo `DESTINO`:
  - `GRUPO_SUR` → autorizaciongrupodelsur@gmail.com
  - `MED_ROSARIO` → cmautorizacion2@gmail.com
  - otros → bandeja-entrada@c2210027.ferozo.com
- Password SMTP debe configurarse en `.env` (MAIL_PASSWORD)

## Estructura de archivos subidos
```
storage/app/autorizaciones/{ID}/        ← adjuntos de autorizaciones
storage/app/autorizaciones/hc/{ID}/     ← historia clínica
storage/app/autorizaciones/traslados/{ID}/
storage/app/autorizaciones/urgentes/{ID}/
storage/app/autorizaciones/internacion/{ID}/
storage/app/sync/{uuid}.xlsx            ← archivos temporales del sync (se eliminan tras aplicar)
```

## Tabla afiliados

La tabla `afiliados` fue extendida con dos columnas nuevas (migración `2026_07_09_123303`):

- `id` — BIGINT UNSIGNED AUTO_INCREMENT, PK. El Eloquent PK del modelo es ahora `id` (entero). `NRO_DOC` pasó a UNIQUE KEY.
- `ESTADO` — ENUM('ACTIVO','BAJA') DEFAULT 'ACTIVO'. Los afiliados dados de baja conservan sus datos pero no se les pueden cargar nuevas autorizaciones, traslados ni urgentes.

Métodos del modelo `Afiliado`:
- `isActivo()` / `isBaja()` — retornan bool
- `scopeActivos($query)` — filtra por ESTADO='ACTIVO'

### Convención de rutas por módulo

| Módulo | Parámetro de ruta | Ejemplo |
|---|---|---|
| admin | `$afiliado->id` (entero) | `/admin/afiliados/42` |
| autorizaciones | `NRO_DOC` (string) | `/autorizaciones/afiliados/12345678` |
| recupero | `NRO_DOC` (string) | `/recupero/afiliados/12345678` |

### Campos NOT NULL sin default en `afiliados`
`EMAIL`, `ESTADO_CIVIL`, `NACIONALIDAD`, `PROVINCIA`, `FECHA_ALTA`, `PRESTACION`

Al crear afiliados nuevos (vía sync), se pasan `''` como defaults para estos campos si el Excel no los trae.

### Fechas en la tabla
`FECHA_NACIMIENTO`, `FECHA_ALTA`, `FECHA_EDICION`, `TS_BEGIN` se almacenan como `varchar` en formato `d/m/Y`. PhpSpreadsheet con `setReadDataOnly(true)` devuelve seriales numéricos de Excel (ej: 22916); el `AfiliadoSyncController` los convierte con `PhpSpreadsheet\Shared\Date::excelToDateTimeObject()`.

## Sincronización mensual de afiliados

**Controller:** `app/Http/Controllers/Admin/AfiliadoSyncController.php`

**Rutas:**
```
GET  /admin/afiliados/sync           → admin.afiliados.sync
POST /admin/afiliados/sync/preview   → admin.afiliados.sync.preview
POST /admin/afiliados/sync/apply     → admin.afiliados.sync.apply
```
(Declaradas antes de `/afiliados/{id}` para evitar conflicto de ruteo.)

**Flujo:**
1. Admin sube un `.xlsx` o `.xls` con la nómina mensual.
2. `preview()` parsea el archivo, lo guarda en `storage/local/sync/{uuid}.xlsx` y construye 3 listas:
   - **Nuevos** — DNI en el Excel pero no en la BD → se insertan automáticamente al aplicar.
   - **Actualizados** — DNI en ambos, con diferencias en campos clave → se sobreescriben al aplicar.
   - **Candidatos a baja** — ACTIVO en la BD pero ausente del Excel → checkboxes para que el admin confirme individualmente.
3. `apply()` re-parsea el archivo temporal, aplica los cambios y elimina el archivo.

**Detección de columnas:** el controller normaliza los encabezados (mayúsculas, sin tildes, sin separadores) y los compara contra alias predefinidos. La única columna obligatoria es la de DNI (`NRO_DOC`, `DNI`, `DOCUMENTO`, etc.).

**Campos cubiertos por el mapper:**
`NRO_DOC`, `APELLIDO_NOMBRE`, `CUIL`, `CUIL_TITULAR`, `PARENTESCO`, `SEXO`, `FECHA_NACIMIENTO`, `DOMICILIO`, `DEPARTAMENTO`, `PROVINCIA`, `TELEFONO`, `CELULAR`, `CELULAR2`, `EMAIL`, `PRESTACION`, `FECHA_ALTA`, `ESTADO_CIVIL`, `NACIONALIDAD`

## Visualización del ESTADO en los módulos

| Módulo | Búsqueda | Perfil |
|---|---|---|
| admin | Badge + fila gris para BAJA | Badge, alerta roja, botones dar de baja / reactivar |
| autorizaciones | Badge + fila gris para BAJA, botón "Ver historial" | Badge, alerta roja, sin botón "Nueva autorización" |
| recupero | Badge + fila gris para BAJA | Badge, alerta roja |
| comun | — | Aviso amarillo al afiliado para que contacte a la OS |

La API AJAX de búsqueda (`/api/afiliados/buscar`) devuelve el campo `ESTADO` para que los resultados en JS puedan diferenciar visualmente.

## Arquitectura multi-tenant (Zenda)

### Cómo funciona
- **DB central (landlord):** `zenda` en MySQL. Tabla `tenants` con `id`, `name`, `slug`, `database`, `config (JSON)`, `is_active`.
- **DB por cliente (tenant):** cada registro en `tenants` apunta a una base de datos MySQL separada (ej: `OSPL`).
- **Identificación:** el middleware `InitializeTenancy` (prepended) extrae el subdomain del host. `ospl.zenda.com.ar` → slug `ospl` → busca en landlord → inicializa conexión `tenant`.
- **Fallback dev:** `TENANCY_FALLBACK=ospl` en `.env` para desarrollo local (sin subdomain). En tests: vacío (`phpunit.xml` lo sobreescribe) para no interferir con `DatabaseTransactions`.

### Conexiones en `config/database.php`
| Nombre | DB | Uso |
|---|---|---|
| `mysql` | del `.env` (OSPL en dev) | conexión por defecto antes de init |
| `landlord` | `zenda` | tabla `tenants`, modelo `Tenant` |
| `tenant` | dinámica por request | todos los modelos de negocio tras init |

### Variables `.env` relevantes
```
DB_LANDLORD_DATABASE=zenda
TENANCY_FALLBACK=ospl           # slug a usar si no hay subdomain
TENANCY_BASE_DOMAIN=zenda.com.ar
SUPERADMIN_PASSWORD=            # ← DEBE CONFIGURARSE
```

### Panel super-admin
URL: `/superadmin` — autenticación por password único (no Laravel auth).
Solo para el desarrollador. No hace falta DB de usuarios extra.

Funciones: CRUD de tenants, configuración de mail/branding/módulos por JSON.

**Primer uso:** poner `SUPERADMIN_PASSWORD` en `.env` y reiniciar el server.

### Aprovisionamiento de nuevo tenant
```bash
# 1. Crear el tenant en el panel super-admin (o via tinker)
# 2. Provisionar DB + migraciones:
php artisan tenant:provision {slug}
```
El comando crea la DB MySQL si no existe y corre todas las migraciones del tenant.

### Route model binding de Tenant
Registrado en `AppServiceProvider::boot()` explícitamente sobre la conexión `landlord`:
```php
Route::bind('tenant', fn($value) => Tenant::on('landlord')->findOrFail($value));
```

### Configuración JSON del tenant
```json
{
  "mail": { "from_address": "", "from_name": "", "password": "" },
  "branding": { "color_primary": "#274156", "color_secondary": "#1c6e8c" },
  "modules": { "autorizaciones": true, "auditoria": true, ... }
}
```

## Convenciones
- Los campos de tablas legacy van en MAYÚSCULAS (NRO_DOC, APELLIDO_NOMBRE, etc.)
- `APELLIDO_NOMBRE` es siempre el campo de nombre completo (unificado, no separar)
- Usar Eloquent con los modelos en `app/Models/`
- Controladores organizados por módulo en `app/Http/Controllers/{Modulo}/`
- Vistas en `resources/views/{modulo}/`

## GraphQL API (Lighthouse)

Endpoint: `POST /graphql` — sin autenticación requerida por ahora.
GraphiQL IDE: `GET /graphiql` (solo en APP_ENV=local).
Schema: `graphql/schema.graphql`
Resolvers custom: `app/GraphQL/Mutations/`

Queries disponibles:
- `autorizaciones(ESTADO, NRO_DOC, first, page)` — paginado, filtros opcionales
- `autorizacion(ID_DOCUMENTO)` — detalle + afiliado anidado
- `afiliados(search, first, page)` — busca por nombre/DNI/CUIL
- `afiliado(NRO_DOC)` — detalle + autorizaciones anidadas
- `autorizacionesPendientes` — todas las pendientes

Mutations:
- `updateEstadoAutorizacion(ID_DOCUMENTO, ESTADO, MOTIVO_RECHAZO?, AUDITOR?)` — cambia estado y devuelve el objeto actualizado

## Estado actual de la migración
- [x] Configuración base Laravel + MySQL
- [x] Modelos Eloquent (Afiliado, Autorizacion, AutUrgente, Traslado, Turno, etc.)
- [x] Middleware CheckRole
- [x] AuthController (login/logout/cambio de contraseña)
- [x] Md5UserProvider (compatibilidad con passwords legacy)
- [x] Rutas (~55 rutas para todos los módulos)
- [x] Layout Blade + Bootstrap (colores corporativos #274156 / #1c6e8c)
- [x] Menú lateral por rol
- [x] Vistas home básicas de cada módulo
- [x] API GraphQL con Lighthouse (queries + mutation, relaciones anidadas, paginación)
- [x] Vista y lógica de autorizaciones (create/show/edit — módulo autorizaciones y admin)
- [x] Vista y lógica de afiliados (buscar/detalles — admin, autorizaciones, comun)
- [x] Integración Mail facade (autorizacion-creada, autorizacion-rechazada)
- [x] Upload de archivos con Storage (ArchivoController)
- [x] Generación de PDFs con DomPDF (PdfController — autorizacion y urgente)
- [x] Módulo Salud Mental (autorizaciones CRUD + evoluciones)
- [x] Módulo Auditoria (urgentes — create/show/index)
- [x] Gestión de usuarios (admin — create/edit/index)
- [x] Traslados (create/index)
- [x] Módulo Liquidaciones (home con stats, autorizaciones, traslados, internaciones, medicación)
- [x] Módulo Recupero (home con stats, internaciones con detalle, buscar afiliado)
- [x] Tests automatizados (73 tests — Unit + Feature contra MySQL real)
- [x] Afiliados: PK `id` auto-increment + columna ESTADO (ACTIVO/BAJA) + bloqueo de nuevas autorizaciones para BAJA
- [x] Sincronización mensual de afiliados desde Excel (preview + apply con checkboxes para bajas)
- [x] ESTADO BAJA visible en todos los módulos (badge, alerta, restricción de acciones)
- [x] Arquitectura multi-tenant SaaS (Zenda): DB landlord, TenantManager, InitializeTenancy, panel super-admin

## Tests automatizados

Correr: `php artisan test`

La suite usa MySQL (base `OSPL`) con `DatabaseTransactions` en los feature tests — sin datos permanentes.

### Unit (sin DB)
- `UserTest` — `hasRole`, `isAdmin`, `isPrimerLogin`
- `AutorizacionTest` — scopes `pendientes`/`autorizadas`, tabla y PK
- `AfiliadoTest` — scope `buscar`, PK entero `id`, relación `hasMany`

### Feature (contra MySQL OSPL)
- `Auth/LoginTest` — login por rol, credenciales inválidas, primer login, logout, sin sesión
- `Auth/RoleAccessTest` — cada rol accede a su módulo, acceso cruzado devuelve 403
- `Admin/AdminTest` — home, afiliados (por `id`), autorizaciones, crear usuario
- `Liquidaciones/LiquidacionesTest` — home, listados con filtros, show/404
- `Recupero/RecuperoTest` — home, internaciones, búsqueda de afiliados, show/404

> **Nota colación MySQL:** `whereHas` entre `internaciones` (utf8mb3_spanish2_ci) y `afiliados` (utf8mb3_general_ci) causa error 1267. Los controllers de internaciones usan `whereIn` con DNIs pre-consultados para evitarlo.

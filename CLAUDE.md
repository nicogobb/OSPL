# CLAUDE.md — OSPL Laravel

## Descripción del proyecto
Migración del sistema OSPL (Obra Social) de PHP procedural a Laravel 13. El sistema gestiona autorizaciones médicas, afiliados y múltiples módulos por rol.

## Stack
- Laravel 13 + PHP 8.5
- MySQL (base de datos `OSPL` existente)
- Blade + Bootstrap 4.6
- DataTables 1.13

## Base de datos
- Host: localhost:3306 (root, sin password)
- DB: `OSPL` (25 tablas, datos de producción del sistema anterior)
- Las tablas ya existen — NO correr `php artisan migrate` sobre todas las migraciones, ya que las tablas del dominio existen.
- Solo se crearon las tablas de sistema de Laravel: `cache`, `jobs`, `sessions`, `migrations`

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
```

## Tabla afiliados

La tabla `afiliados` fue extendida con dos columnas nuevas (migración `2026_07_09_123303`):

- `id` — BIGINT UNSIGNED AUTO_INCREMENT, PK. El Eloquent PK del modelo es ahora `id` (entero). `NRO_DOC` pasó a UNIQUE KEY.
- `ESTADO` — ENUM('ACTIVO','BAJA') DEFAULT 'ACTIVO'. Los afiliados dados de baja conservan sus datos pero no se les pueden cargar nuevas autorizaciones, traslados ni urgentes.

Métodos del modelo `Afiliado`:
- `isActivo()` / `isBaja()` — retornan bool
- `scopeActivos($query)` — filtra por ESTADO='ACTIVO'

Todos los links y rutas que referencian un afiliado usan `$afiliado->id` (no `NRO_DOC`).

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
- [x] Rutas (47 rutas definidas para todos los módulos)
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

## Tests automatizados

Correr: `php artisan test`

La suite usa MySQL (base `OSPL`) con `DatabaseTransactions` en los feature tests — sin datos permanentes.

### Unit (sin DB)
- `UserTest` — `hasRole`, `isAdmin`, `isPrimerLogin`
- `AutorizacionTest` — scopes `pendientes`/`autorizadas`, tabla y PK
- `AfiliadoTest` — scope `buscar`, PK string, relación `hasMany`

### Feature (contra MySQL OSPL)
- `Auth/LoginTest` — login por rol, credenciales inválidas, primer login, logout, sin sesión
- `Auth/RoleAccessTest` — cada rol accede a su módulo, acceso cruzado devuelve 403
- `Admin/AdminTest` — home, afiliados, autorizaciones, crear usuario
- `Liquidaciones/LiquidacionesTest` — home, listados con filtros, show/404
- `Recupero/RecuperoTest` — home, internaciones, búsqueda de afiliados, show/404

> **Nota:** el `whereHas` entre `internaciones` (utf8mb3_spanish2_ci) y `afiliados` (utf8mb3_general_ci) causa error de colación MySQL. Los controllers de internaciones usan `whereIn` con DNIs pre-consultados para evitarlo.

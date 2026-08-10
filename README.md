# SaludAR — Plataforma SaaS para Obras Sociales

**SaludAR** es una plataforma multi-tenant SaaS para gestión de obras sociales. Cada cliente tiene su propio subdominio y base de datos MySQL. El código base es único; las diferencias entre clientes se manejan por configuración JSON.

El primer cliente es **OSPL** (Obra Social del Personal Ladrillero): migración de su sistema legacy PHP procedural a Laravel 13.

---

## Stack

| Capa | Tecnología |
|---|---|
| Backend | Laravel 13 · PHP 8.5 |
| Base de datos | MySQL (DB central `zenda` + DB por tenant) |
| Frontend | Blade · Bootstrap 4.6 · DataTables 1.13 · Font Awesome 6 |
| PDF | DomPDF (`barryvdh/laravel-dompdf`) |
| Email | SMTP Fastmail |
| Excel | PhpSpreadsheet (`phpoffice/phpspreadsheet ^5.8`) |

---

## Arquitectura multi-tenant

```
saludar.com.ar          ← dominio base
ospl.saludar.com.ar     ← tenant OSPL → DB: OSPL
cliente2.saludar.com.ar ← tenant futuro → DB: cliente2
```

- **DB central (`zenda`):** tabla `tenants` con configuración de cada cliente.
- **DB por tenant:** base de datos MySQL separada, provisionada con `tenant:provision`.
- **Identificación:** el middleware `InitializeTenancy` detecta el slug del subdominio y conecta la DB correspondiente. En local se usa `TENANCY_FALLBACK` en `.env`.

---

## Requisitos

- PHP 8.5
- Composer
- MySQL 5.7+

---

## Instalación

```bash
# 1. Clonar e instalar dependencias
git clone <repo>
cd laravel
composer install

# 2. Configurar entorno
cp .env.example .env
php artisan key:generate
```

Editar `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=OSPL
DB_USERNAME=root
DB_PASSWORD=

DB_LANDLORD_DATABASE=zenda
TENANCY_FALLBACK=ospl
TENANCY_BASE_DOMAIN=saludar.com.ar
SUPERADMIN_PASSWORD=tu_password_aqui

MAIL_HOST=smtp.fastmail.com
MAIL_PORT=587
MAIL_USERNAME=contacto@saludar.com.ar
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
```

```bash
# 3. Crear tablas de sistema Laravel
php artisan migrate --path=database/migrations/0001_01_01_000001_create_cache_table.php
php artisan migrate --path=database/migrations/0001_01_01_000002_create_jobs_table.php

# 4. Crear DB landlord y tabla tenants
php artisan migrate --path=database/migrations/landlord --database=landlord

# 5. Provisionar el primer tenant (crea DB + migraciones + usuario admin inicial)
php artisan tenant:provision ospl

# 6. Levantar servidor de desarrollo
php artisan serve --host=0.0.0.0 --port=8000
```

---

## Panel super-admin

URL: `http://localhost:8000/superadmin`
Autenticación: contraseña única configurada en `SUPERADMIN_PASSWORD` en `.env`.

Funciones:
- Crear / editar / eliminar tenants
- Configurar mail, branding (colores, nombre corto) y módulos habilitados por cliente
- Ver el comando de provisioning para cada tenant

---

## Provisionar un nuevo tenant

```bash
# 1. Crear el tenant desde el panel super-admin
# 2. Provisionar (crea DB MySQL + corre migraciones + crea usuario admin)
php artisan tenant:provision {slug}
```

El comando muestra las credenciales del usuario `admin` al finalizar.
El sistema fuerza el cambio de contraseña en el primer login.

Para desarrollo local, agregar el subdominio a `/etc/hosts`:
```bash
sudo sh -c 'echo "127.0.0.1   {slug}.saludar.local" >> /etc/hosts'
```

---

## Módulos y roles

| Rol | URL | Función |
|---|---|---|
| `admin` | `/admin` | Afiliados, autorizaciones, usuarios, sync Excel |
| `autorizaciones` | `/autorizaciones` | Cargar y gestionar órdenes médicas + traslados |
| `auditoria` | `/auditoria` | Autorizaciones urgentes |
| `saludmental` | `/saludmental` | Salud mental — autorización + evolución clínica |
| `liquidaciones` | `/liquidaciones` | Consultas: autorizaciones, traslados, internaciones, medicación |
| `recupero` | `/recupero` | Recupero de gastos — internaciones + búsqueda de afiliados |
| `comun` | `/comun` | Portal del afiliado |

---

## Autenticación

Login por `username`. Las contraseñas legacy están en **MD5**; el provider `Md5UserProvider` las soporta. Los usuarios nuevos usan bcrypt.

---

## Sincronización mensual de afiliados

El módulo admin incluye sincronización desde Excel (`.xlsx`/`.xls`) en `/admin/afiliados/sync`:

1. Subir la nómina mensual
2. Previsualización con tres categorías: nuevos, actualizados, candidatos a baja
3. Aplicar cambios (las bajas requieren confirmación individual por checkbox)

---

## Gestión de ESTADO de afiliados

Los afiliados tienen estado `ACTIVO` o `BAJA`. Efecto por módulo:

| Módulo | Efecto |
|---|---|
| admin | Badge + fila gris; botones dar de baja / reactivar |
| autorizaciones | Badge + fila gris; sin botón "Nueva autorización" |
| recupero | Badge + alerta en perfil |
| comun | Aviso al afiliado para contactar a la OS |

---

## Archivos subidos

```
storage/app/autorizaciones/{ID}/
storage/app/autorizaciones/hc/{ID}/
storage/app/autorizaciones/traslados/{ID}/
storage/app/autorizaciones/urgentes/{ID}/
storage/app/autorizaciones/internacion/{ID}/
storage/app/sync/{uuid}.xlsx    ← temporales del sync (se eliminan al aplicar)
```

---

## Email

Routing según campo `DESTINO` de la autorización:

| DESTINO | Destinatario |
|---|---|
| `GRUPO_SUR` | autorizaciongrupodelsur@gmail.com |
| `MED_ROSARIO` | cmautorizacion2@gmail.com |
| Otros | bandeja-entrada interna |

---

## Tests

```bash
php artisan test
```

73 tests (Unit + Feature) contra MySQL real con `DatabaseTransactions`.

---

## Configuración PHP local requerida

Editar `/usr/local/etc/php/8.5/php.ini`:

```ini
memory_limit = 512M
upload_max_filesize = 25M
post_max_size = 30M
```

---

## Landing page

Cuando alguien accede al dominio raíz (sin subdominio de tenant), se muestra una landing page de marketing en `resources/views/landing.blade.php`. Incluye descripción de módulos, ventajas y CTA de contacto.

## Documentación interna

Toda excluida del repo vía `.gitignore` (queda local, no se versiona).

- `CLAUDE.md` — guía técnica detallada para desarrollo.
- `PLANNING.md` — índice de los planes en `planning/` (estado de cada uno).
- `planning/` — planes de infraestructura/migraciones (deploy, SSL, backups, migración de
  proveedor). Cada plan nuevo que se arma se agrega ahí y se indexa en `PLANNING.md`.
- `docs/` — documentación operativa de referencia: `TESTING.md` (plan de testing manual
  comparado con el sistema legacy), `CREDENTIALS.md`, `FASTMAIL_SETUP.md`,
  `AUDIT_2026-08-08.md` (auditoría general).
- `legal/` — borradores de términos de servicio, política de privacidad y contrato de
  encargado de tratamiento.

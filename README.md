# OSPL — Sistema de Gestión de Obra Social

Sistema de gestión de autorizaciones médicas, afiliados y prestadores para OSPL (Obra Social). Migración del sistema legacy PHP procedural a **Laravel 13**.

## Stack

- **Backend:** Laravel 13 · PHP 8.5
- **Base de datos:** MySQL (DB `OSPL`)
- **Frontend:** Blade · Bootstrap 4.6 · DataTables · Boxicons
- **PDF:** DomPDF (`barryvdh/laravel-dompdf`)
- **Email:** SMTP Hostinger

## Requisitos

- PHP 8.2+
- Composer
- MySQL 5.7+ / MariaDB
- Base de datos `OSPL` existente (migración desde sistema legacy)

## Instalación

```bash
# 1. Clonar el repositorio
git clone https://github.com/nicogobb/OSPL.git
cd OSPL

# 2. Instalar dependencias
composer install

# 3. Configurar entorno
cp .env.example .env
php artisan key:generate

# 4. Editar .env con los datos de la BD y SMTP
#    DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
#    MAIL_PASSWORD

# 5. Crear tablas de sistema Laravel (sessions, cache, jobs)
#    Las tablas del dominio (afiliados, autorizaciones, etc.) ya existen en la BD
php artisan migrate --path=database/migrations/0001_01_01_000001_create_cache_table.php
php artisan migrate --path=database/migrations/0001_01_01_000002_create_jobs_table.php

# 6. Crear tabla de sesiones manualmente (si no existe)
mysql -u root -p OSPL < database/sql/create_sessions.sql

# 7. Crear symlink de storage
php artisan storage:link

# 8. Levantar servidor de desarrollo
php artisan serve --host=127.0.0.1 --port=8000
```

## Módulos y roles

| Rol | URL | Función |
|---|---|---|
| `admin` | `/admin` | Gestión de afiliados y autorizaciones |
| `autorizaciones` | `/autorizaciones` | Cargar y gestionar órdenes médicas |
| `auditoria` | `/auditoria` | Autorizaciones urgentes |
| `saludmental` | `/saludmental` | Salud mental — evolución clínica |
| `liquidaciones` | `/liquidaciones` | Consultas de liquidación |
| `recupero` | `/recupero` | Recupero de gastos |
| `comun` | `/comun` | Portal del afiliado |

## Autenticación

Login por `username`. Las contraseñas del sistema legacy están en **MD5**; el provider custom (`Md5UserProvider`) las soporta y las rehashea automáticamente a **bcrypt** en el primer login.

## Archivos subidos

Los archivos se almacenan en `storage/app/autorizaciones/`:

```
storage/app/autorizaciones/
├── archivos/{ID}/      ← adjuntos de autorizaciones
├── urgentes/{ID}/      ← adjuntos de urgentes
├── hc/{ID}/            ← historia clínica
├── traslados/{ID}/     ← traslados
├── turnos/{ID}/        ← turnos
└── internacion/{ID}/   ← internaciones
```

Para migrar archivos del sistema legacy:
```bash
cp -r /path/to/OSPL_prod/autorizaciones/archivos/* storage/app/autorizaciones/archivos/
cp -r /path/to/OSPL_prod/autorizaciones/urgentes/* storage/app/autorizaciones/urgentes/
```

## Email

Routing de emails según campo `DESTINO` de la autorización:

| DESTINO | Destinatario |
|---|---|
| `GRUPO_SUR` | autorizaciongrupodelsur@gmail.com |
| `MED_ROSARIO` | cmautorizacion2@gmail.com |
| Otros | bandeja-entrada interna |

Configurar `MAIL_PASSWORD` en `.env` con la contraseña de `contacto@zenda-ospl.com`.

## Documentos

- [`CLAUDE.md`](CLAUDE.md) — guía técnica para desarrollo con Claude Code
- [`TESTING.md`](TESTING.md) — plan de testing comparado con sistema legacy

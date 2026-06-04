# Plan de Testing — Migración OSPL a Laravel

> Comparar cada funcionalidad con el sistema legacy en `/Users/nicogobb/Desktop/OSPL_prod`
> Servidor Laravel: `http://127.0.0.1:8000` | Contraseña de todos los usuarios: `627577Quemiras`

---

## 1. AUTENTICACIÓN

| # | Acción | Sistema legacy | Laravel nuevo | Estado |
|---|--------|---------------|---------------|--------|
| 1.1 | Login con usuario válido | `index.php` → redirige a `/{rol}/home.php` | `/` → redirige a `/{rol}/home` | ⬜ |
| 1.2 | Login con credenciales incorrectas | Muestra error en página | Muestra error en formulario | ⬜ |
| 1.3 | Login con `FIRST=SI` (primer acceso) | Redirige a cambio de contraseña | Redirige a `/cambiar-contrasena` | ⬜ |
| 1.4 | Cambio de contraseña en primer login | `cambiar_pass.php` | `/cambiar-contrasena` | ⬜ |
| 1.5 | Logout | Destruye sesión, vuelve a login | POST `/logout`, vuelve a `/` | ⬜ |
| 1.6 | Acceso a URL sin sesión | Redirige a `index.php?err=2` | Redirige a `/` (login) | ⬜ |
| 1.7 | Acceso a módulo con rol incorrecto | Redirige a `index.php?err=2` | Error 403 | ⬜ |

**Usuarios para testear:**
- `admin` / `627577Quemiras` → rol admin
- `audi` / `627577Quemiras` → rol auditoria
- `auto` / `627577Quemiras` → rol autorizaciones
- `saludmental` / `627577Quemiras` → rol saludmental
- `liquidaciones` / `627577Quemiras` → rol liquidaciones
- `recupero` / `627577Quemiras` → rol recupero
- `comun` / `627577Quemiras` → rol comun

---

## 2. MÓDULO ADMIN

### 2.1 Panel principal
| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 2.1.1 | Ver estadísticas (afiliados, pendientes, cargadas hoy, usuarios) | `admin/home.php` | `/admin/home` | ⬜ |

### 2.2 Gestión de Afiliados
| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 2.2.1 | Listar afiliados con DataTable (búsqueda, paginación) | `admin/afiliados.php` | `/admin/afiliados` | ⬜ |
| 2.2.2 | Ver detalle de afiliado (datos + autorizaciones) | `admin/detalles.php?afi_detalles={CUIL}` | `/admin/afiliados/{id}` | ⬜ |
| 2.2.3 | Editar datos del afiliado | `admin/editar.php` | `/admin/afiliados/{id}/editar` | ⬜ |
| 2.2.4 | Dar de baja afiliado | `admin/afi_baja.php` | DELETE `/admin/afiliados/{id}` | ⬜ |

### 2.3 Autorizaciones (vista admin)
| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 2.3.1 | Listar todas las autorizaciones | `admin/aut_detalles.php` | `/admin/autorizaciones` | ⬜ |
| 2.3.2 | Ver detalle de autorización | `admin/aut_detalles.php?id=X` | `/admin/autorizaciones/{id}` | ⬜ |
| 2.3.3 | Invalidar autorización con motivo | `admin/invalidar_aut.php` | POST `/admin/autorizaciones/{id}/invalidar` | ⬜ |

---

## 3. MÓDULO AUTORIZACIONES

### 3.1 Búsqueda de afiliados
| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 3.1.1 | Buscar por nombre (mínimo 2 caracteres) | `assets/search.php` (AJAX) | `/api/afiliados/buscar?q=X` | ⬜ |
| 3.1.2 | Buscar por DNI | `assets/search.php` | `/api/afiliados/buscar?q=X` | ⬜ |
| 3.1.3 | Ver detalle afiliado + historial autorizaciones | `autorizaciones/aut_detalles.php?afi_dni=X` | `/autorizaciones/afiliados/{nro_doc}` | ⬜ |

### 3.2 Nueva autorización
| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 3.2.1 | Abrir formulario | `autorizaciones/cargar_aut.php` | `/autorizaciones/nueva` | ⬜ |
| 3.2.2 | Buscar y seleccionar afiliado en el form | Búsqueda AJAX en form | Búsqueda AJAX con autocompletado | ⬜ |
| 3.2.3 | Fecha vencimiento se calcula automáticamente (+30 días) | JS en form | JS en form | ⬜ |
| 3.2.4 | Guardar autorización → aparece en BD | INSERT + redirect | POST `/autorizaciones/nueva` + redirect | ⬜ |
| 3.2.5 | **Email se envía al guardar** | PHPMailer → destinatario según DESTINO | Laravel Mail → mismo routing | ⬜ |
| 3.2.6 | - DESTINO=GRUPO_SUR → email a autorizaciongrupodelsur@gmail.com | ✓ | ✓ | ⬜ |
| 3.2.7 | - DESTINO=MED_ROSARIO → email a cmautorizacion2@gmail.com | ✓ | ✓ | ⬜ |
| 3.2.8 | - DESTINO=DEPARTAMENTO_MEDICO → email interno | ✓ | ✓ | ⬜ |
| 3.2.9 | Adjuntar archivos (PDF/JPG/PNG) | `move_uploaded_file` a `archivos/{ID}/` | `Storage::disk('local')` a `autorizaciones/archivos/{ID}/` | ⬜ |

### 3.3 Ver / editar autorización
| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 3.3.1 | Ver detalle completo | `autorizaciones/aut_detalles.php` | `/autorizaciones/{id}` | ⬜ |
| 3.3.2 | Ver archivos adjuntos y descargar | `assets/folder.php` | Sección de archivos en show | ⬜ |
| 3.3.3 | Subir más archivos a una autorización existente | `assets/upload_aut.php` | POST `/archivos/upload/{id}` | ⬜ |
| 3.3.4 | Editar campos de la autorización | `autorizaciones/editar_aut.php` | PUT `/autorizaciones/{id}` | ⬜ |
| 3.3.5 | Rechazar / invalidar con motivo | `autorizaciones/invalidar_aut.php` | POST `/autorizaciones/{id}/invalidar` | ⬜ |
| 3.3.6 | Generar PDF | `assets/aut_pdf.php` | GET `/pdf/autorizacion/{id}` | ⬜ |

### 3.4 Traslados
| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 3.4.1 | Listar traslados | `autorizaciones/traslados.php` | `/autorizaciones/traslados` | ⬜ |
| 3.4.2 | Cargar nuevo traslado | `autorizaciones/traslados_cargar.php` | `/autorizaciones/traslados/nuevo` | ⬜ |

---

## 4. MÓDULO AUDITORÍA

| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 4.1 | Ver panel con últimas urgentes pendientes | `auditoria/home.php` | `/auditoria/home` | ⬜ |
| 4.2 | Listar todas las autorizaciones urgentes | `auditoria/aut_urgentes.php` | `/auditoria/urgentes` | ⬜ |
| 4.3 | Cargar nueva autorización urgente | `auditoria/cargar_aut.php` | `/auditoria/urgentes/nueva` | ⬜ |
| 4.4 | Ver detalle de urgente | `auditoria/detalles.php` | `/auditoria/urgentes/{id}` | ⬜ |
| 4.5 | Rechazar urgente con motivo | `auditoria/invalidar_aut.php` | POST `/auditoria/urgentes/{id}/invalidar` | ⬜ |
| 4.6 | Generar PDF urgente | `assets/aut_pdf.php` (urgentes) | GET `/pdf/urgente/{id}` | ⬜ |

---

## 5. MÓDULO SALUD MENTAL

| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 5.1 | Ver panel | `saludmental/home.php` | `/saludmental/home` | ⬜ |
| 5.2 | Listar autorizaciones | `saludmental/autorizaciones.php` | `/saludmental/autorizaciones` | ⬜ |
| 5.3 | Ver / editar autorización | `saludmental/editar_aut.php` | `/saludmental/autorizaciones/{id}/editar` | ⬜ |
| 5.4 | Ver evolución clínica de un afiliado | `saludmental/evolucion.php` | `/saludmental/evolucion/{nro_doc}` | ⬜ |
| 5.5 | Cargar nueva evolución | `saludmental/cargar_evol.php` | POST `/saludmental/evolucion` | ⬜ |

---

## 6. MÓDULO LIQUIDACIONES

| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 6.1 | Ver panel | `liquidaciones/home.php` | `/liquidaciones/home` | ⬜ |

> ⚠️ Módulo pendiente de implementación completa. Revisar `liquidaciones/consulta.php` del legacy.

---

## 7. MÓDULO RECUPERO

| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 7.1 | Ver panel | `recupero/home.php` | `/recupero/home` | ⬜ |

> ⚠️ Módulo pendiente de implementación completa. Revisar `recupero/recupero_sur.php` del legacy.

---

## 8. MÓDULO COMÚN (Portal Afiliado)

| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 8.1 | Ver panel | `comun/home.php` | `/comun/home` | ⬜ |
| 8.2 | Ver datos propios del afiliado | `comun/afiliados.php` | `/comun/afiliados` | ⬜ |

---

## 9. FUNCIONALIDADES TRANSVERSALES

### 9.1 Archivos
| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 9.1.1 | Descargar archivo adjunto | Acceso directo a `autorizaciones/archivos/{ID}/` | GET `/archivos/download?path=X` (auth requerido) | ⬜ |
| 9.1.2 | Eliminar archivo | `assets/folder.php` (acción delete) | DELETE `/archivos?path=X` | ⬜ |

### 9.2 Email
| # | Acción | Servidor SMTP | Estado |
|---|--------|--------------|--------|
| 9.2.1 | Email al crear autorización | smtp.hostinger.com:465 (SSL) | ⬜ |
| 9.2.2 | Email al rechazar autorización | smtp.hostinger.com:465 (SSL) | ⬜ |
> **Nota:** Configurar `MAIL_PASSWORD` en `.env` con la contraseña de `contacto@zenda-ospl.com`

### 9.3 PDFs
| # | Acción | Legacy | Laravel | Estado |
|---|--------|--------|---------|--------|
| 9.3.1 | PDF de autorización | `assets/aut_pdf.php` (FPDF) | GET `/pdf/autorizacion/{id}` (DomPDF) | ⬜ |
| 9.3.2 | PDF de urgente | `assets/aut_urg_pdf.php` (FPDF) | GET `/pdf/urgente/{id}` (DomPDF) | ⬜ |

---

## 10. CHECKLIST DE DATOS CRÍTICOS

Antes de pasar a producción, verificar con datos reales:

- [ ] ¿El campo `APELLIDO_NOMBRE` muestra correctamente caracteres especiales (ñ, tildes)?
- [ ] ¿Las fechas del formato `d/m/Y H:i:s` del legacy se muestran correctamente?
- [ ] ¿Los DNIs de 7 y 8 dígitos funcionan en la búsqueda?
- [ ] ¿Los CUIL_TITULAR funcionan para listar grupo familiar?
- [ ] ¿Los estados `FINALIZADO` (mayúsculas, del legacy) se muestran como badge verde?
- [ ] ¿Los archivos subidos en el sistema legacy son accesibles? (requiere migrar los archivos físicos de `OSPL_prod/autorizaciones/archivos/` a `storage/app/autorizaciones/archivos/`)
- [ ] ¿La contraseña SMTP está configurada en `.env`?

---

## 11. MIGRACIÓN DE ARCHIVOS FÍSICOS

Los archivos subidos en el sistema legacy están en:
```
OSPL_prod/autorizaciones/archivos/{ID}/
OSPL_prod/autorizaciones/urgentes/{ID}/
OSPL_prod/autorizaciones/hc/{ID}/
OSPL_prod/autorizaciones/traslados/{ID}/
```

Copiar a:
```
laravel/storage/app/autorizaciones/archivos/{ID}/
laravel/storage/app/autorizaciones/urgentes/{ID}/
laravel/storage/app/autorizaciones/hc/{ID}/
laravel/storage/app/autorizaciones/traslados/{ID}/
```

Comando sugerido (ejecutar una vez):
```bash
cp -r /Users/nicogobb/Desktop/OSPL_prod/autorizaciones/archivos/* \
      /Users/nicogobb/Desktop/laravel/storage/app/autorizaciones/archivos/

cp -r /Users/nicogobb/Desktop/OSPL_prod/autorizaciones/urgentes/* \
      /Users/nicogobb/Desktop/laravel/storage/app/autorizaciones/urgentes/
```

---

## Leyenda
- ⬜ Sin testear
- ✅ OK — funciona igual o mejor que el legacy
- ❌ Error — documentar el problema
- ⚠️ Diferencia — funciona pero con diferencias a revisar

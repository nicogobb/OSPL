# Plan: Dominio saludar.com.ar + SSL Wildcard

**Dominio:** `saludar.com.ar` (registrado en nic.ar)  
**EC2:** `52.67.30.229` (Ubuntu 24.04, sa-east-1)  
**Objetivo:** `ospl.saludar.com.ar` con HTTPS + wildcard para futuros tenants

---

## Fase 1 — Route 53: Hosted Zone

**Dónde:** AWS Console → Route 53 → Hosted Zones

1. Click **Create hosted zone**
2. Completar:
   - Domain name: `saludar.com.ar`
   - Type: **Public hosted zone**
   - Click **Create**

3. Route 53 crea automáticamente dos registros:
   - `NS` — 4 nameservers (los vamos a necesitar en el paso siguiente)
   - `SOA` — ignorar

4. **Anotar los 4 nameservers NS**, tienen el formato:
   ```
   ns-XXX.awsdns-XX.com
   ns-XXX.awsdns-XX.net
   ns-XXX.awsdns-XX.org
   ns-XXX.awsdns-XX.co.uk
   ```

    <!-- ns-1924.awsdns-48.co.uk.
    ns-486.awsdns-60.com.
    ns-941.awsdns-53.net.
    ns-1050.awsdns-03.org. -->

---

## Fase 2 — nic.ar: Cambiar Nameservers

**Dónde:** nic.ar → Mi cuenta → saludar.com.ar → Editar nameservers

1. Reemplazar los nameservers actuales por los 4 de Route 53
2. Guardar cambios
3. **Esperar propagación:** entre 30 min y 24 hs

Verificar propagación (correr desde tu Mac):
```bash
dig NS saludar.com.ar @8.8.8.8
```
Cuando devuelva los nameservers de AWS, la propagación terminó.

---

## Fase 3 — Route 53: Registros DNS

**Dónde:** AWS Console → Route 53 → Hosted Zones → saludar.com.ar → Create record

Crear estos 3 registros (uno por uno, o en batch via JSON):

| Tipo | Nombre              | Valor          | TTL |
|------|---------------------|----------------|-----|
| A    | saludar.com.ar      | 52.67.30.229   | 300 |
| A    | *.saludar.com.ar    | 52.67.30.229   | 300 |
| A    | ospl.saludar.com.ar | 52.67.30.229   | 300 |

> El registro `*` cubre automáticamente cualquier subdominio nuevo (nuevos tenants).
> El registro `ospl` es redundante pero explícito — opcional.

Verificar (después de la propagación):
```bash
dig A ospl.saludar.com.ar @8.8.8.8
# Debe devolver 52.67.30.229
```

---

## Fase 4 — EC2: Instalar Certbot con plugin Route 53

Conectarse al EC2:
```bash
zendaec2
```

Instalar certbot y el plugin de Route 53:
```bash
sudo apt update
sudo apt install -y python3-certbot-dns-route53
```

Verificar instalación:
```bash
certbot --version
```

---

## Fase 5 — EC2: Credenciales AWS para Certbot

Certbot necesita permisos para agregar registros TXT en Route 53 (validación DNS-01).

### Opción A — IAM Role en la instancia EC2 (recomendada)

**En AWS Console → EC2 → tu instancia → Actions → Security → Modify IAM Role:**

1. Si no tenés un IAM Role, crear uno:
   - AWS Console → IAM → Roles → Create role
   - Trusted entity: EC2
   - Permissions: buscar y agregar `AmazonRoute53FullAccess` (o crear política custom más restrictiva)
   - Nombre: `zenda-ec2-role`

2. Asignar el role a la instancia EC2

Esto es lo más seguro — no hay credenciales en disco.

### Opción B — AWS credentials file (alternativa si no podés usar IAM Role)

```bash
mkdir -p ~/.aws
cat > ~/.aws/credentials << 'EOF'
[default]
aws_access_key_id = TU_ACCESS_KEY
aws_secret_access_key = TU_SECRET_KEY
EOF
chmod 600 ~/.aws/credentials
```

Las keys deben pertenecer a un usuario IAM con permiso `AmazonRoute53FullAccess`.

---

## Fase 6 — EC2: Obtener Certificado Wildcard

Con certbot instalado y credenciales configuradas:

```bash
sudo certbot certonly \
  --dns-route53 \
  -d saludar.com.ar \
  -d "*.saludar.com.ar" \
  --email contacto@saludar.com.ar \
  --agree-tos \
  --non-interactive
```

Certbot:
1. Crea un registro `TXT _acme-challenge.saludar.com.ar` en Route 53
2. Let's Encrypt lo verifica
3. Descarga el certificado a `/etc/letsencrypt/live/saludar.com.ar/`

Archivos resultantes:
- `/etc/letsencrypt/live/saludar.com.ar/fullchain.pem` — certificado
- `/etc/letsencrypt/live/saludar.com.ar/privkey.pem` — clave privada

---

## Fase 7 — EC2: Configurar Nginx con HTTPS

Editar la config de Nginx:
```bash
sudo nano /etc/nginx/sites-available/zenda
```

Reemplazar el contenido con:
```nginx
# Redirigir HTTP → HTTPS
server {
    listen 80;
    server_name saludar.com.ar *.saludar.com.ar;
    return 301 https://$host$request_uri;
}

# HTTPS
server {
    listen 443 ssl;
    server_name saludar.com.ar *.saludar.com.ar;

    ssl_certificate     /etc/letsencrypt/live/saludar.com.ar/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/saludar.com.ar/privkey.pem;
    ssl_protocols       TLSv1.2 TLSv1.3;
    ssl_ciphers         HIGH:!aNULL:!MD5;

    root /var/www/zenda/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.5-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }

    client_max_body_size 30M;
}
```

Aplicar cambios:
```bash
sudo nginx -t && sudo systemctl reload nginx
```

---

## Fase 8 — EC2: Actualizar .env

```bash
nano /var/www/zenda/.env
```

Cambiar / agregar:
```env
APP_URL=https://saludar.com.ar
TENANCY_BASE_DOMAIN=saludar.com.ar
APP_DEBUG=false
```

Limpiar caché:
```bash
cd /var/www/zenda
php artisan config:cache
php artisan route:cache
```

---

## Fase 9 — EC2: Renovación automática del certificado

Let's Encrypt vence cada 90 días. Certbot instala un cron automático, pero verificar:

```bash
sudo systemctl status certbot.timer
```

Si no está activo:
```bash
sudo systemctl enable certbot.timer
sudo systemctl start certbot.timer
```

Test de renovación (sin renovar realmente):
```bash
sudo certbot renew --dry-run
```

---

## Fase 10 — Local: Actualizar /etc/hosts y aliases

En tu Mac, reemplazar las líneas de `zenda2` por `saludar`:

```bash
sudo nano /etc/hosts
```

Cambiar:
```
52.67.30.229  ospl.zenda2.com.ar
52.67.30.229  zenda2.com.ar
```
Por (temporario, mientras no propaga DNS):
```
52.67.30.229  ospl.saludar.com.ar
52.67.30.229  saludar.com.ar
```

Una vez que el DNS propague, **eliminar estas líneas** (el dominio real resuelve solo).

Actualizar aliases en `.zshrc` si es necesario (cambiar referencias a zenda2).

---

## Fase 11 — Código: Renombrar referencias a Zenda → SaludAR

En el repo local:

```bash
# Buscar referencias a cambiar
grep -r "zenda" resources/views/ --include="*.blade.php" -l
grep -r "Zenda" resources/views/ --include="*.blade.php" -l
```

Archivos clave a actualizar:
- `resources/views/landing.blade.php` — nombre del producto, email de contacto
- `CLAUDE.md` — referencias al nombre
- `README.md`

Email de contacto: `contacto@saludar.com.ar` (configurar en Hostinger cuando el dominio apunte)

---

## Checklist final

- [ ] Fase 1: Hosted zone creada en Route 53
- [ ] Fase 2: Nameservers de nic.ar actualizados
- [ ] Fase 3: Registros DNS A creados (raíz + wildcard)
- [ ] Propagación DNS verificada (`dig`)
- [ ] Fase 4: Certbot instalado en EC2
- [ ] Fase 5: Credenciales AWS configuradas (IAM Role o credentials file)
- [ ] Fase 6: Certificado wildcard obtenido
- [ ] Fase 7: Nginx configurado con HTTPS
- [ ] Fase 8: `.env` actualizado (APP_URL, TENANCY_BASE_DOMAIN, APP_DEBUG=false)
- [ ] Fase 9: Renovación automática verificada
- [ ] Fase 10: `/etc/hosts` local actualizado
- [ ] Fase 11: Referencias "Zenda" → "SaludAR" en el código
- [ ] Verificación final: `https://ospl.saludar.com.ar` carga con candado verde

<?php

return [
    /*
     * Slug del tenant a usar cuando no se detecta ninguno por subdomain.
     * Útil para desarrollo local y tests.
     * Dejar vacío en producción.
     */
    'fallback_tenant' => env('TENANCY_FALLBACK', ''),

    /*
     * Contraseña del panel super-admin.
     * Setear en .env: SUPERADMIN_PASSWORD=tu_contrasena_segura
     */
    'superadmin_password' => env('SUPERADMIN_PASSWORD', ''),

    /*
     * Dominio base de la plataforma (sin subdominio).
     * Se usa para construir la URL de cada tenant.
     */
    'base_domain' => env('TENANCY_BASE_DOMAIN', 'saludar.com.ar'),
];

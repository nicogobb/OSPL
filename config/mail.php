<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | This option controls the default mailer that is used to send all email
    | messages unless another mailer is explicitly specified when sending
    | the message. All additional mailers can be configured within the
    | "mailers" array. Examples of each type of mailer are provided.
    |
    */

    'default' => env('MAIL_MAILER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure all of the mailers used by your application plus
    | their respective settings. Several examples have been configured for
    | you and you are free to add your own as your application requires.
    |
    | Laravel supports a variety of mail "transport" drivers that can be used
    | when delivering an email. You may specify which one you're using for
    | your mailers below. You may also add additional mailers if needed.
    |
    | Supported: "smtp", "sendmail", "mailgun", "ses", "ses-v2",
    |            "postmark", "resend", "log", "array",
    |            "failover", "roundrobin"
    |
    */

    'mailers' => [

        'smtp' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        // Mismo servidor SMTP, credenciales de la casilla no-reply@ — usado por los mailables de
        // aviso automático (autorización creada/aprobada/rechazada/derivada, factura generada), que
        // no esperan respuesta. `contacto@` (mailer "smtp" de arriba) queda solo para prospección.
        'smtp_noreply' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'username' => env('MAIL_NOREPLY_USERNAME'),
            'password' => env('MAIL_NOREPLY_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        // Gmail personal de Nicolás, usado solo para la oferta de diseño web de nicogobb (no
        // SaludAR — ver EnviarLoteOfertaWeb y CLAUDE.md, sección "Oferta de diseño web"). Va
        // separado de los mailers de arriba a propósito: mezclar esta oferta con contacto@saludar.com.ar
        // le mandaría dos mensajes de negocios distintos a la misma persona desde la misma casilla.
        // Requiere una contraseña de aplicación de Gmail (no la contraseña normal de la cuenta,
        // Google no permite SMTP con ella si hay 2FA activo) en MAIL_NICOGOBB_PASSWORD.
        'gmail_nicogobb' => [
            'transport' => 'smtp',
            'host' => 'smtp.gmail.com',
            'port' => 587,
            'username' => env('MAIL_NICOGOBB_USERNAME'),
            'password' => env('MAIL_NICOGOBB_PASSWORD'),
            'timeout' => null,
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'postmark' => [
            'transport' => 'postmark',
            // 'message_stream_id' => env('POSTMARK_MESSAGE_STREAM_ID'),
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'resend' => [
            'transport' => 'resend',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
            'retry_after' => 60,
        ],

        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
            'retry_after' => 60,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    |
    | You may wish for all emails sent by your application to be sent from
    | the same address. Here you may specify a name and address that is
    | used globally for all emails that are sent by your application.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'Laravel')),
    ],

    // "From" de los mailables que van por el mailer "smtp_noreply" (ver arriba).
    'from_noreply' => [
        'address' => env('MAIL_NOREPLY_FROM_ADDRESS', env('MAIL_NOREPLY_USERNAME')),
        'name' => env('MAIL_NOREPLY_FROM_NAME', 'SaludAR'),
    ],

    // Destino de las alertas de `monitor:check` (app/Console/Commands/MonitorearSistema.php).
    'monitor_to' => env('MONITOR_ALERT_EMAIL'),

];

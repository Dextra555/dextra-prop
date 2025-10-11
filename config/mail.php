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
    |            "postmark", "log", "array", "failover", "roundrobin"
    |
    */

    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', 'smtp.mailtrap.io'),
            'port' => env('MAIL_PORT', 2525),
            'encryption' => env('MAIL_ENCRYPTION', 'tls'),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => 30, // Increased timeout for better reliability
            'auth_mode' => null, // Can be 'plain', 'login', 'cram-md5', etc.
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url(env('APP_URL', 'localhost'), PHP_URL_HOST)),
            'verify_peer' => true, // Set to false for self-signed certificates (not recommended for production)
            'verify_peer_name' => true,
            'allow_self_signed' => false,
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
        'address' => env('MAIL_FROM_ADDRESS', 'noreply@' . parse_url(env('APP_URL', 'example.com'), PHP_URL_HOST)),
        'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'Floor Locator')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Markdown Mail Settings
    |--------------------------------------------------------------------------
    |
    | If you are using Markdown based email rendering, you may configure your
    | theme and component paths here, allowing you to customize the design
    | of the emails. Or, you may simply stick with the Laravel defaults!
    |
    */
    'markdown' => [
        'theme' => 'default',

        'paths' => [
            resource_path('views/vendor/mail'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Email Queue Configuration
    |--------------------------------------------------------------------------
    |
    | Here you can specify if emails should be queued instead of sent immediately.
    | This is particularly useful for production environments where you want to
    | offload email sending to a background job.
    |
    */
    'queue' => [
        'enabled' => env('MAIL_QUEUE_ENABLED', false),
        'queue' => env('MAIL_QUEUE', 'emails'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Failed Email Logging
    |--------------------------------------------------------------------------
    |
    | Configure where failed emails should be logged. This is useful for
    | debugging email sending issues.
    |
    */
    'log_channel' => env('MAIL_LOG_CHANNEL', 'stack'),
    
    /*
    |--------------------------------------------------------------------------
    | Email Preview
    |--------------------------------------------------------------------------
    |
    | In development, you may want to preview emails in the browser instead of
    | sending them. Set this to true to enable the email preview route.
    | Access it at /_mailer/preview
    |
    */
    'preview' => [
        'enabled' => env('MAIL_PREVIEW_ENABLED', env('APP_DEBUG', false)),
        'route' => [
            'prefix' => '_mailer',
            'middleware' => ['web'],
        ],
    ],

];

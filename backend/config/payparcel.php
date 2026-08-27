<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Payment provider
    |--------------------------------------------------------------------------
    | Provider activo: "fake" (simulado, MVP). O secret assina os webhooks
    | com HMAC-SHA256. Ver docs/05-dominio-financeiro.md §8 e docs/08 §4.
    */

    'payment_provider' => env('PAYPARCEL_PAYMENT_PROVIDER', 'fake'),

    'webhook_secret' => env('PAYPARCEL_WEBHOOK_SECRET', 'fake-webhook-secret-dev'),

    // Tolerância anti-replay para webhooks (minutos).
    'webhook_tolerance_minutes' => 5,

    /*
    | Sandbox: forçar aprovação no submit mesmo com score alto.
    | O risk engine corre na mesma e a decisão fica auditada.
    */
    'auto_approve_orders' => (bool) env('PAYPARCEL_AUTO_APPROVE_ORDERS', false),

    'risk' => [
        'medium_max_auto_approve_cents' => (int) env('PAYPARCEL_RISK_MEDIUM_LIMIT', 150000),
    ],

    'llm' => [
        'driver' => env('PAYPARCEL_LLM_DRIVER', 'simulator'),
        'api_key' => env('PAYPARCEL_LLM_API_KEY', ''),
        'base_url' => env('PAYPARCEL_LLM_BASE_URL', 'https://api.openai.com/v1'),
        'model' => env('PAYPARCEL_LLM_MODEL', 'gpt-4o-mini'),
    ],

    'vapid' => [
        'public_key' => env('VAPID_PUBLIC_KEY', ''),
        'private_key' => env('VAPID_PRIVATE_KEY', ''),
        'subject' => env('VAPID_SUBJECT', 'mailto:noreply@payparcel.test'),
    ],
];

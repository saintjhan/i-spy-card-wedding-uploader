<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AI Automation
    |--------------------------------------------------------------------------
    |
    | Controls whether AI processing is enabled for uploaded media.
    |
    */

    'enabled' => env('AI_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | n8n Webhook
    |--------------------------------------------------------------------------
    |
    | Laravel sends photo analysis jobs to this n8n webhook.
    |
    */

    'n8n_webhook_url' => env('N8N_WEBHOOK_URL'),

    /*
    |--------------------------------------------------------------------------
    | n8n Callback
    |--------------------------------------------------------------------------
    |
    | n8n sends the completed AI analysis back to Laravel using this URL.
    |
    */

    'n8n_callback_url' => env('N8N_CALLBACK_URL'),

    /*
    |--------------------------------------------------------------------------
    | Shared Secret
    |--------------------------------------------------------------------------
    |
    | Used to authenticate communication between Laravel and n8n.
    |
    */

    'n8n_secret' => env('N8N_SECRET'),

];
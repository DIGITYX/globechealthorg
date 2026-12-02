<?php

/*
|--------------------------------------------------------------------------
| SaaS: one platform, many institutes (database per institute)
|--------------------------------------------------------------------------
| The platform ("landlord") database lists the institutes, their web
| addresses, plans and subscriptions. Each institute has its own database
| with the full GAHSC schema. GAHSC itself is the first institute and keeps
| its existing database, so nothing changes for it.
|
| TENANCY_ENABLED=false turns the whole layer off (the site then runs on the
| .env database exactly as before).
*/

return [
    'enabled' => (bool) env('TENANCY_ENABLED', false),

    // Connection name of the platform database (config/database.php).
    'landlord_connection' => 'landlord',

    // Web addresses that belong to the platform itself and to no institute
    // (the super-admin panel works on these and on every institute address).
    'central_domains' => array_filter(array_map('trim', explode(',', (string) env('TENANCY_CENTRAL_DOMAINS', '')))),

    // New institute databases are called <prefix><slug> (e.g. t_sunrise).
    'database_prefix' => env('TENANCY_DB_PREFIX', 't_'),

    // Structure of a new institute database (no data): database/tenant/schema.sql
    'template' => database_path('tenant/schema.sql'),

    // The server IP institutes point their domain to (shown in the panel).
    'server_ip' => env('TENANCY_SERVER_IP', '189.72.186.191'),
];

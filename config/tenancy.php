<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Central domains
    |--------------------------------------------------------------------------
    |
    | Requests from these domains will stay on the central database.
    | Non-central domains must match records in tenant_domains.
    |
    */
    'central_domains' => array_values(
        array_filter(
            array_map('trim', explode(',', (string) env('TENANT_CENTRAL_DOMAIN', '127.0.0.1,localhost')))
        )
    ),

    /*
    |--------------------------------------------------------------------------
    | Central connection
    |--------------------------------------------------------------------------
    |
    | The landlord / central database connection name.
    |
    */
    'central_connection' => env('TENANCY_CENTRAL_CONNECTION', env('DB_CONNECTION', 'mysql')),

    /*
    |--------------------------------------------------------------------------
    | Tenant connection template
    |--------------------------------------------------------------------------
    |
    | Template from config/database.php used to build tenant runtime connection.
    |
    */
    'tenant_connection_template' => env('TENANCY_TENANT_CONNECTION_TEMPLATE', 'tenant_connection'),

    /*
    |--------------------------------------------------------------------------
    | Tenant runtime connection
    |--------------------------------------------------------------------------
    |
    | Runtime connection name used after tenant is resolved.
    |
    */
    'tenant_runtime_connection' => env('TENANCY_TENANT_RUNTIME_CONNECTION', 'tenant'),

    /*
    |--------------------------------------------------------------------------
    | Header fallbacks
    |--------------------------------------------------------------------------
    |
    | Optional headers for debugging / gateway scenarios.
    |
    */
    'identification' => [
        'domain_header' => env('TENANCY_DOMAIN_HEADER', 'X-Tenant-Domain'),
        'id_header' => env('TENANCY_ID_HEADER', 'X-Tenant-Id'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Behavior
    |--------------------------------------------------------------------------
    */
    'abort_status_when_not_found' => (int) env('TENANCY_NOT_FOUND_STATUS', 404),
    'queue_monitor' => filter_var(env('TENANCY_QUEUE_MONITOR', true), FILTER_VALIDATE_BOOL),
];

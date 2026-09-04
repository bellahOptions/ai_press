<?php

return [
    'api_url' => env('PRINTBUKA_API_URL'),
    'api_token' => env('PRINTBUKA_API_TOKEN'),

    /*
    |--------------------------------------------------------------------
    | Role mapping
    |--------------------------------------------------------------------
    | Printbuka role slug => Alet Spatie role name. A null value means the
    | migrated user is imported with no role and flagged in the activity
    | log for manual assignment — never silently over-grant access.
    | 'customer' is always excluded upstream and never reaches this map.
    */
    'role_map' => [
        'super_admin'        => 'Super Admin',
        'managing_director'  => 'Super Admin',
        'operations_manager' => 'Operations Manager',
        'hr'                 => 'Operations Manager',
        'customer_service'   => 'Front Desk',
        'office_assistant'   => 'Front Desk',
        'machine_operator'   => 'Operator',
        'designer'           => 'Operator',
        'personal_assistant' => null,
        'staff_pending'      => null,
    ],

    // Roles considered a confident/exact match — anything else in the map
    // (including nulls) gets flagged in the activity log for manual review.
    'confident_roles' => [
        'super_admin',
        'operations_manager',
        'customer_service',
        'machine_operator',
    ],
];

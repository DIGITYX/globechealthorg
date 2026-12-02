<?php

return [

    'guards' => [
        // SaaS super admins (platform database), see App\Models\Platform\PlatformUser.
        'platform' => [
            'driver' => 'session',
            'provider' => 'platform_users',
        ],
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
        'center' => [
            'driver' => 'session',
            'provider' => 'centers',
        ],
        // Exam staff and teachers (Employee Login).
        'staff' => [
            'driver' => 'session',
            'provider' => 'staff_members',
        ],
    ],


    'providers' => [
        'platform_users' => [
            'driver' => 'eloquent',
            'model' => App\Models\Platform\PlatformUser::class,
        ],
        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],
        'centers' => [
            'driver' => 'eloquent',
            'model' => App\Models\AddInstitute::class,
        ],
        'staff_members' => [
            'driver' => 'eloquent',
            'model' => App\Models\StaffMember::class,
        ],
    ],

];

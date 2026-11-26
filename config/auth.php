<?php

return [

    'guards' => [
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

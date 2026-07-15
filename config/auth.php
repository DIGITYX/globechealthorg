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
    ],

];

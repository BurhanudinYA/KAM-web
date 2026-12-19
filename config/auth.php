<?php

use Illuminate\Support\Facades\App;

return [
    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'password' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],

        'penyewa' => [
            'driver' => 'session',
            'provider' => 'penyewas',
        ],

        'calon_penyewa' => [
            'driver' => 'session',
            'provider' => 'calon_penyewa',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],

        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],

        'penyewas' => [
            'driver' => 'eloquent',
            'model' => App\Models\Penyewa::class,
        ],

        'calon_penyewas' => [
            'driver' => 'eloquent',
            'model' => App\Models\CalonPenyewa::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),
];

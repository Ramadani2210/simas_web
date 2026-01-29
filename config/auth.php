<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | Ini adalah guard default dan broker reset password untuk aplikasi.
    | Kamu bisa ubah ini sesuai kebutuhan.
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Guard untuk autentikasi. 'web' untuk user biasa dan admin (karena pakai model User).
    | 'ortu' untuk orang tua (model OrangTua).
    | 'admin' ditambahkan khusus untuk admin (opsional, bisa pakai guard 'web' kalau tidak pisah).
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'ortu' => [
            'driver' => 'session',
            'provider' => 'orang_tua',
        ],

        // Guard khusus admin (opsional, kalau ingin pisah middleware atau session)
        'admin' => [
            'driver' => 'session',
            'provider' => 'users', // pakai model User yang sama
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | Provider untuk ambil data user dari database.
    | 'users' untuk user/admin (model User).
    | 'orang_tua' untuk orang tua.
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],

        'orang_tua' => [
            'driver' => 'eloquent',
            'model' => App\Models\OrangTua::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    |
    | Konfigurasi reset password.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],

        'orang_tua' => [
            'provider' => 'orang_tua',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | Waktu timeout konfirmasi password (dalam detik).
    |
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
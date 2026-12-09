<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Midtrans Server Key
    |--------------------------------------------------------------------------
    |
    | Server Key digunakan untuk autentikasi request dari server ke Midtrans.
    | Dapatkan dari Midtrans Dashboard > Settings > Access Keys.
    |
    */

    'server_key' => env('MIDTRANS_SERVER_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Midtrans Client Key
    |--------------------------------------------------------------------------
    |
    | Client Key digunakan untuk Snap.js di frontend.
    | Dapatkan dari Midtrans Dashboard > Settings > Access Keys.
    |
    */

    'client_key' => env('MIDTRANS_CLIENT_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Production Mode
    |--------------------------------------------------------------------------
    |
    | Set true jika sudah siap menerima pembayaran nyata (production).
    | Set false untuk mode sandbox (testing).
    |
    */

    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),

    /*
    |--------------------------------------------------------------------------
    | Sanitize Input
    |--------------------------------------------------------------------------
    |
    | Aktifkan sanitasi untuk membersihkan input dari karakter berbahaya.
    |
    */

    'is_sanitized' => true,

    /*
    |--------------------------------------------------------------------------
    | 3D Secure
    |--------------------------------------------------------------------------
    |
    | Aktifkan 3D Secure untuk keamanan tambahan pada pembayaran kartu kredit.
    |
    */

    'is_3ds' => true,

];

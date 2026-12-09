<?php

/**
 * File: bootstrap/providers.php
 * Fungsi: Pendaftaran Service Provider aplikasi
 * Deskripsi: Mendefinisikan daftar service provider utama (AppServiceProvider) yang dimuat saat aplikasi start.
 */

use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
];

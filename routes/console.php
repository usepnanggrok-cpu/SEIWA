<?php

/**
 * File: routes/console.php
 * Fungsi: Rute perintah CLI Artisan
 * Deskripsi: Mendefinisikan command line schedule dan utilitas console artisan pada aplikasi.
 */

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

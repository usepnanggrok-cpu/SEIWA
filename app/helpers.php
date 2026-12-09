<?php

/**
 * File: app/helpers.php
 * Fungsi: Kumpulan fungsi pembantu (helper functions) global aplikasi
 * Deskripsi: Menyediakan fungsi helper pemformatan tanggal dan waktu berdasarkan preferensi pengguna, format mata uang, dan utilitas lainnya.
 */

use Carbon\Carbon;
use Carbon\CarbonInterface;

if (! function_exists('app_date_format')) {
    /**
     * Mendapatkan format tanggal yang dipilih pengguna dari session atau default.
     */
    function app_date_format(): string
    {
        return session('user_preferences.date_format', 'd/m/Y');
    }
}

if (! function_exists('app_time_format')) {
    /**
     * Mendapatkan format waktu (12 jam atau 24 jam) yang dipilih pengguna.
     */
    function app_time_format(bool $withSeconds = false): string
    {
        $timePref = session('user_preferences.time_format', '24');
        if ($timePref === '12') {
            return $withSeconds ? 'h:i:s A' : 'h:i A';
        }

        return $withSeconds ? 'H:i:s' : 'H:i';
    }
}

if (! function_exists('app_datetime_format')) {
    /**
     * Mendapatkan kombinasi format tanggal dan waktu aktif.
     */
    function app_datetime_format(bool $withSeconds = false): string
    {
        return app_date_format().' '.app_time_format($withSeconds);
    }
}

if (! function_exists('format_app_date')) {
    /**
     * Format objek tanggal / string ke format tanggal preferensi pengguna.
     */
    function format_app_date($date): string
    {
        if (! $date) {
            return '-';
        }

        if (! ($date instanceof CarbonInterface)) {
            try {
                $date = Carbon::parse($date);
            } catch (Throwable $e) {
                return (string) $date;
            }
        }

        return $date->format(app_date_format());
    }
}

if (! function_exists('format_app_datetime')) {
    /**
     * Format objek tanggal / string ke format tanggal & waktu preferensi pengguna.
     */
    function format_app_datetime($date, bool $withSeconds = false): string
    {
        if (! $date) {
            return '-';
        }

        if (! ($date instanceof CarbonInterface)) {
            try {
                $date = Carbon::parse($date);
            } catch (Throwable $e) {
                return (string) $date;
            }
        }

        return $date->format(app_datetime_format($withSeconds));
    }
}

if (! function_exists('format_app_time')) {
    /**
     * Format objek tanggal / string ke format waktu preferensi pengguna.
     */
    function format_app_time($date, bool $withSeconds = false): string
    {
        if (! $date) {
            return '-';
        }

        if (! ($date instanceof CarbonInterface)) {
            try {
                $date = Carbon::parse($date);
            } catch (Throwable $e) {
                return (string) $date;
            }
        }

        return $date->format(app_time_format($withSeconds));
    }
}

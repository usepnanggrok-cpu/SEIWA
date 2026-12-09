<?php

/**
 * File: tests/Feature/ExampleTest.php
 * Fungsi: Contoh feature test sistem
 * Deskripsi: Menguji ketersediaan endpoint dasar aplikasi.
 */

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertRedirect();
    }
}

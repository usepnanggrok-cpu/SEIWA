<?php

/**
 * File: tests/Feature/ProfileTest.php
 * Fungsi: Feature test modul profil pengguna
 * Deskripsi: Menguji pembaruan informasi profil, validasi input, dan pergantian password user.
 */

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use DatabaseTransactions;

    public function test_authenticated_user_can_view_profile_page_and_sidebar_link(): void
    {
        $user = User::factory()->create(['status' => 'active']);

        $response = $this->actingAs($user)->get(route('profile.index'));

        $response->assertStatus(200);
        $response->assertSee('Profile');
        $response->assertSee('Edit Data Profile');
        $response->assertSee($user->email);
    }

    public function test_user_can_update_name_email_and_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@gmail.com',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)
            ->from(route('profile.index'))
            ->put(route('settings.update-profile'), [
                'name' => 'New User Name',
                'email' => 'newuser@gmail.com',
                'profile_photo' => UploadedFile::fake()->image('avatar.jpg', 200, 200),
            ]);

        $response->assertRedirect(route('profile.index'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('New User Name', $user->name);
        $this->assertSame('newuser@gmail.com', $user->email);
        $this->assertNotNull($user->profile_photo);
        Storage::disk('public')->assertExists($user->profile_photo);
    }

    public function test_user_can_update_password_with_valid_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'secret123',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)
            ->from(route('profile.index'))
            ->put(route('settings.update-password'), [
                'current_password' => 'secret123',
                'password' => 'newpass123',
                'password_confirmation' => 'newpass123',
            ]);

        $response->assertRedirect(route('profile.index'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue(Hash::check('newpass123', $user->password));
    }

    public function test_password_update_fails_with_invalid_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'secret123',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)
            ->from(route('profile.index'))
            ->put(route('settings.update-password'), [
                'current_password' => 'wrongpass',
                'password' => 'newpass123',
                'password_confirmation' => 'newpass123',
            ]);

        $response->assertRedirect(route('profile.index'));
        $response->assertSessionHasErrors('current_password');
    }
}

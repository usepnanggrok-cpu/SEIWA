<?php

/**
 * File: app/Http/Requests/User/UpdateUserRequest.php
 * Fungsi: Form Request update akun pengguna
 * Deskripsi: Memvalidasi perubahan informasi profil dan status akun pengguna.
 */

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? $this->route('user');

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$userId,
            'role' => 'required|in:admin,user',
            'status' => 'required|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email pengguna wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
            'role.required' => 'Peran pengguna wajib dipilih.',
            'status.required' => 'Status pengguna wajib dipilih.',
        ];
    }
}

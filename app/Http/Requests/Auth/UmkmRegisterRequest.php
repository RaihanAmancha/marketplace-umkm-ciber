<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UmkmRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],

            'business_name' => ['required', 'string', 'max:255', Rule::unique('umkm_profiles', 'business_name')],
            'business_type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'business_phone' => ['required', 'string', 'max:30'],
            'business_email' => ['nullable', 'string', 'email', 'max:255'],
            'nib_number' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama pemilik',
            'email' => 'alamat email',
            'phone' => 'nomor telepon',
            'password' => 'kata sandi',
            'business_name' => 'nama usaha',
            'business_type' => 'jenis usaha',
            'description' => 'deskripsi usaha',
            'address' => 'alamat usaha',
            'city' => 'kota',
            'province' => 'provinsi',
            'postal_code' => 'kode pos',
            'business_phone' => 'telepon usaha',
            'business_email' => 'email usaha',
            'nib_number' => 'nomor NIB',
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Requests\Umkm;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUmkmProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        $profile = $this->user()->umkmProfile;

        return $profile !== null && $this->user()->can('update', $profile);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'business_name' => [
                'required', 'string', 'max:255',
                Rule::unique('umkm_profiles', 'business_name')->ignore($this->user()->umkmProfile?->id),
            ],
            'business_type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'nib_number' => ['nullable', 'string', 'max:50'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'business_name' => 'nama usaha',
            'business_type' => 'jenis usaha',
            'description' => 'deskripsi',
            'address' => 'alamat',
            'city' => 'kota',
            'province' => 'provinsi',
            'postal_code' => 'kode pos',
            'phone' => 'telepon',
            'email' => 'email usaha',
            'nib_number' => 'nomor NIB',
            'logo' => 'logo usaha',
        ];
    }
}

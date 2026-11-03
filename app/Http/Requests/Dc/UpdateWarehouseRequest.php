<?php

declare(strict_types=1);

namespace App\Http\Requests\Dc;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWarehouseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole(UserRole::DcOfficer, UserRole::SuperAdmin);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'code' => [
                'required', 'string', 'max:20', 'alpha_dash:ascii',
                Rule::unique('warehouses', 'code')->ignore($this->route('warehouse')->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'code' => 'kode gudang',
            'name' => 'nama gudang',
            'address' => 'alamat',
            'phone' => 'telepon',
            'is_active' => 'status aktif',
        ];
    }
}

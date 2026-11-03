<?php

declare(strict_types=1);

namespace App\Http\Requests\Dc;

use Illuminate\Foundation\Http\FormRequest;

class AdjustInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('adjust', $this->route('inventory'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'safety_stock' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'rack_location' => ['nullable', 'string', 'max:50'],
            'reason' => ['required', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'quantity' => 'jumlah stok',
            'safety_stock' => 'batas stok aman',
            'rack_location' => 'lokasi rak',
            'reason' => 'alasan penyesuaian',
        ];
    }
}

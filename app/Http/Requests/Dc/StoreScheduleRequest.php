<?php

declare(strict_types=1);

namespace App\Http\Requests\Dc;

use App\Models\DistributionSchedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', DistributionSchedule::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->where('is_active', true)],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'driver_name' => ['nullable', 'string', 'max:100'],
            'vehicle_number' => ['nullable', 'string', 'max:20'],
            'destination' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'order_ids' => ['nullable', 'array'],
            'order_ids.*' => ['integer', Rule::exists('orders', 'id')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul jadwal',
            'warehouse_id' => 'gudang',
            'scheduled_date' => 'tanggal distribusi',
            'driver_name' => 'nama pengemudi',
            'vehicle_number' => 'nomor kendaraan',
            'destination' => 'tujuan',
            'notes' => 'catatan',
            'order_ids' => 'pesanan',
        ];
    }
}

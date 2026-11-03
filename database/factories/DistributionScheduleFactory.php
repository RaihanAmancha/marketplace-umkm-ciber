<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ScheduleStatus;
use App\Models\DistributionSchedule;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<DistributionSchedule>
 */
class DistributionScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'DS-'.now()->format('Ymd').'-'.Str::upper(Str::random(5)),
            'title' => 'Pengiriman '.fake()->city(),
            'warehouse_id' => Warehouse::factory(),
            'scheduled_date' => fake()->dateTimeBetween('now', '+2 weeks'),
            'driver_name' => fake()->name(),
            'vehicle_number' => 'B '.fake()->numberBetween(1000, 9999).' '.Str::upper(Str::random(3)),
            'destination' => fake()->address(),
            'status' => ScheduleStatus::Scheduled,
            'created_by' => User::factory()->dcOfficer(),
        ];
    }
}

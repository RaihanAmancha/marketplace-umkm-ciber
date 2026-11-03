<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\RevenueStatus;
use App\Models\Concerns\HasUuid;
use Database\Factories\RevenueFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Revenue extends Model
{
    /** @use HasFactory<RevenueFactory> */
    use HasFactory;

    use HasUuid;

    protected $fillable = [
        'order_id',
        'umkm_profile_id',
        'gross_amount',
        'platform_fee',
        'net_amount',
        'status',
        'settled_at',
    ];

    protected function casts(): array
    {
        return [
            'gross_amount' => 'decimal:2',
            'platform_fee' => 'decimal:2',
            'net_amount' => 'decimal:2',
            'status' => RevenueStatus::class,
            'settled_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<UmkmProfile, $this>
     */
    public function umkmProfile(): BelongsTo
    {
        return $this->belongsTo(UmkmProfile::class);
    }
}

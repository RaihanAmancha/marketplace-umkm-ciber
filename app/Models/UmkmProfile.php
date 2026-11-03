<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UmkmStatus;
use App\Models\Concerns\HasUuid;
use Database\Factories\UmkmProfileFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class UmkmProfile extends Model
{
    /** @use HasFactory<UmkmProfileFactory> */
    use HasFactory;

    use HasUuid;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'business_name',
        'slug',
        'business_type',
        'description',
        'address',
        'city',
        'province',
        'postal_code',
        'phone',
        'email',
        'logo_path',
        'nib_number',
        'status',
        'approval_notes',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => UmkmStatus::class,
            'approved_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * @return HasMany<UmkmDocument, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(UmkmDocument::class);
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * @return HasMany<Revenue, $this>
     */
    public function revenues(): HasMany
    {
        return $this->hasMany(Revenue::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', UmkmStatus::Approved);
    }

    public function isApproved(): bool
    {
        return $this->status === UmkmStatus::Approved;
    }
}

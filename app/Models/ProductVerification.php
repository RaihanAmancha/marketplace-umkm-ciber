<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\VerificationAction;
use Database\Factories\ProductVerificationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVerification extends Model
{
    /** @use HasFactory<ProductVerificationFactory> */
    use HasFactory;

    protected $fillable = [
        'product_id',
        'actor_id',
        'action',
        'status_from',
        'status_to',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'action' => VerificationAction::class,
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}

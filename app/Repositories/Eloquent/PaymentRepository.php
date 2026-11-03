<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends BaseRepository<Payment>
 */
class PaymentRepository extends BaseRepository implements PaymentRepositoryInterface
{
    public function __construct(Payment $model)
    {
        parent::__construct($model);
    }

    public function paginateByFilters(?string $search = null, ?PaymentStatus $status = null, int $perPage = 15): LengthAwarePaginator
    {
        return $this->query()
            ->with(['order', 'invoice', 'user', 'verifier'])
            ->when($search, function (Builder $query, string $search): void {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                $query->where(function (Builder $inner) use ($like): void {
                    $inner->where('payment_number', 'like', $like)
                        ->orWhereHas('order', fn (Builder $q) => $q->where('order_number', 'like', $like))
                        ->orWhereHas('user', fn (Builder $q) => $q->where('name', 'like', $like));
                });
            })
            ->when($status, fn (Builder $query, PaymentStatus $status) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function countByStatus(PaymentStatus $status): int
    {
        return $this->query()->where('status', $status)->count();
    }
}

<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Generates human-readable, unique reference numbers such as
 * INV-20260707-0001. Uniqueness is guaranteed by counting existing rows
 * for the current day and retrying with a random suffix on collision
 * (the unique index on the column is the final guard).
 */
class ReferenceNumberGenerator
{
    /**
     * @param  class-string<Model>  $modelClass
     */
    public function generate(string $prefix, string $modelClass, string $column): string
    {
        $date = now()->format('Ymd');
        $base = sprintf('%s-%s-', $prefix, $date);

        /** @var Model $model */
        $model = new $modelClass;

        $count = $model->newQuery()
            ->withoutGlobalScopes()
            ->where($column, 'like', $base.'%')
            ->count();

        $candidate = $base.str_pad((string) ($count + 1), 4, '0', STR_PAD_LEFT);

        // Guard against race conditions: fall back to a random suffix when the
        // sequential candidate is already taken.
        while ($model->newQuery()->withoutGlobalScopes()->where($column, $candidate)->exists()) {
            $candidate = $base.Str::upper(Str::random(6));
        }

        return $candidate;
    }
}

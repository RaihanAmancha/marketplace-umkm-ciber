<?php

declare(strict_types=1);

if (! function_exists('rupiah')) {
    /**
     * Format a number as Indonesian Rupiah, e.g. "Rp15.000".
     */
    function rupiah(float|int|string|null $amount): string
    {
        $value = (float) ($amount ?? 0);

        return 'Rp'.number_format($value, 0, ',', '.');
    }
}

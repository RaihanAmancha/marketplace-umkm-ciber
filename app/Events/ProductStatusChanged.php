<?php

declare(strict_types=1);

namespace App\Events;

use App\Enums\ProductStatus;
use App\Enums\VerificationAction;
use App\Models\Product;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductStatusChanged
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public Product $product,
        public VerificationAction $action,
        public ProductStatus $from,
        public ProductStatus $to,
        public ?string $notes = null,
    ) {}
}

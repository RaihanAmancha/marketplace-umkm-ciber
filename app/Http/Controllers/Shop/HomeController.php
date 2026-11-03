<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly ProductRepositoryInterface $products) {}

    public function index(): View
    {
        return view('shop.home', [
            'featuredProducts' => $this->products->featured(8),
            'latestProducts' => $this->products->latestPublished(8),
            'categories' => Category::query()
                ->active()
                ->whereNull('parent_id')
                ->ordered()
                ->withCount('products')
                ->get(),
        ]);
    }
}

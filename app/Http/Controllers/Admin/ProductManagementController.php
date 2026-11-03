<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\ProductVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductManagementController extends Controller
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly ProductVerificationService $verificationService,
    ) {}

    public function index(Request $request): View
    {
        $status = ProductStatus::tryFrom($request->string('status')->toString());

        return view('admin.products.index', [
            'products' => $this->products->paginateByFilters(
                search: $request->string('q')->toString() ?: null,
                status: $status,
            ),
            'statuses' => ProductStatus::cases(),
            'activeStatus' => $status,
            'search' => $request->string('q')->toString(),
        ]);
    }

    public function show(Product $product): View
    {
        $product->load([
            'umkmProfile.user',
            'category',
            'images',
            'documents',
            'verifications.actor',
            'inventories.warehouse',
        ]);

        return view('admin.products.show', ['product' => $product]);
    }

    public function publish(Request $request, Product $product): RedirectResponse
    {
        $this->authorize('publish', $product);

        $this->verificationService->publish($product, $request->user());

        return back()->with('success', 'Produk "'.$product->name.'" dipublikasikan ke marketplace.');
    }

    public function unpublish(Request $request, Product $product): RedirectResponse
    {
        $this->authorize('unpublish', $product);

        $this->verificationService->unpublish($product, $request->user());

        return back()->with('success', 'Produk "'.$product->name.'" ditarik dari marketplace.');
    }

    public function toggleFeatured(Request $request, Product $product): RedirectResponse
    {
        abort_unless($request->user()->can('publish', $product) || $product->isPublished(), 403);

        $product->forceFill(['is_featured' => ! $product->is_featured])->save();

        return back()->with('success', $product->is_featured
            ? 'Produk dijadikan produk unggulan.'
            : 'Produk dihapus dari produk unggulan.');
    }
}

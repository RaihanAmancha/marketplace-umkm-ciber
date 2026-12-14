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
use Inertia\Inertia;
use Inertia\Response;

class ProductManagementController extends Controller
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly ProductVerificationService $verificationService,
    ) {}

    public function index(Request $request): Response
    {
        $search = $request->string('q')->toString();
        $status = ProductStatus::tryFrom($request->string('status')->toString());

        $products = $this->products->paginateByFilters(
            search: $search ?: null,
            status: $status,
        )->through(fn (Product $product): array => [
            'id' => $product->id,
            'uuid' => $product->uuid,
            'name' => $product->name,
            'sku' => $product->sku,
            'primary_image_url' => $product->primaryImageUrl(),
            'umkm_name' => $product->umkmProfile->business_name ?? '-',
            'price' => (float) $product->price,
            'stock' => (int) $product->stock,
            'is_featured' => (bool) $product->is_featured,
            'status' => [
                'value' => $product->status->value,
                'label' => $product->status->label(),
                'color' => $product->status->color(),
            ],
            'show_url' => route('admin.products.show', $product),
        ]);

        return Inertia::render('Admin/Products/Index', [
            'products' => $products,
            'statuses' => collect(ProductStatus::cases())->map(fn (ProductStatus $s): array => [
                'value' => $s->value,
                'label' => $s->label(),
            ])->values()->all(),
            'filters' => [
                'q' => $search,
                'status' => $status?->value ?? '',
            ],
        ]);
    }

    public function show(Request $request, Product $product): Response
    {
        $product->load([
            'umkmProfile.user',
            'category',
            'images',
            'documents',
            'verifications.actor',
            'inventories.warehouse',
        ]);

        return Inertia::render('Admin/Products/Show', [
            'canPublish' => $request->user()->can('publish', $product),
            'canUnpublish' => $request->user()->can('unpublish', $product),
            'product' => [
                'id' => $product->id,
                'uuid' => $product->uuid,
                'name' => $product->name,
                'sku' => $product->sku,
                'category_name' => $product->category->name ?? '-',
                'umkm_name' => $product->umkmProfile->business_name ?? '-',
                'price' => (float) $product->price,
                'stock' => (int) $product->stock,
                'unit' => $product->unit,
                'views_count' => (int) $product->views_count,
                'published_at_formatted' => $product->published_at?->translatedFormat('d M Y') ?? '-',
                'description' => $product->description,
                'is_published' => $product->isPublished(),
                'is_featured' => (bool) $product->is_featured,
                'status' => [
                    'value' => $product->status->value,
                    'label' => $product->status->label(),
                    'color' => $product->status->color(),
                ],
                'images' => $product->images->map(fn ($image): array => [
                    'id' => $image->id,
                    'url' => $image->url(),
                ])->values()->all(),
                'inventories' => $product->inventories->map(fn ($inventory): array => [
                    'id' => $inventory->id,
                    'warehouse_name' => $inventory->warehouse->name ?? '-',
                    'rack_location' => $inventory->rack_location,
                    'quantity' => (int) $inventory->quantity,
                ])->values()->all(),
                'verifications' => $product->verifications->map(fn ($verification): array => [
                    'id' => $verification->id,
                    'action' => [
                        'value' => $verification->action->value,
                        'label' => $verification->action->label(),
                        'color' => $verification->action->color(),
                    ],
                    'created_at_formatted' => $verification->created_at->translatedFormat('d M Y H:i'),
                    'actor_name' => $verification->actor?->name ?? 'Sistem',
                    'notes' => $verification->notes,
                ])->values()->all(),
            ],
        ]);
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

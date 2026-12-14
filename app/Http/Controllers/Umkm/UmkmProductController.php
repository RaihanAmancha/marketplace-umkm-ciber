<?php

declare(strict_types=1);

namespace App\Http\Controllers\Umkm;

use App\Enums\ProductDocumentType;
use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Umkm\StoreProductRequest;
use App\Http\Requests\Umkm\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDocument;
use App\Models\ProductImage;
use App\Models\ProductVerification;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class UmkmProductController extends Controller
{
    private const UNITS = ['pcs', 'pack', 'box', 'botol', 'kg', 'gram', 'lusin'];

    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly ProductService $productService,
    ) {}

    public function index(Request $request): Response
    {
        $status = ProductStatus::tryFrom($request->string('status')->toString());
        $search = $request->string('q')->toString();

        $paginator = $this->products->paginateByFilters(
            search: $search ?: null,
            status: $status,
            umkmProfileId: $request->user()->umkmProfile->id,
        );

        return Inertia::render('Umkm/Products/Index', [
            'title' => 'Produk Saya',
            'products' => $paginator->through(fn (Product $product): array => [
                'id' => $product->id,
                'uuid' => $product->uuid,
                'name' => $product->name,
                'sku' => $product->sku,
                'category_name' => $product->category?->name ?? '-',
                'price' => (float) $product->price,
                'stock' => (int) $product->stock,
                'unit' => $product->unit,
                'primary_image_url' => $product->primaryImageUrl(),
                'status' => [
                    'value' => $product->status->value,
                    'label' => $product->status->label(),
                    'color' => $product->status->color(),
                ],
                'can_update' => $request->user()->can('update', $product),
            ]),
            'statuses' => collect(ProductStatus::cases())
                ->map(fn (ProductStatus $case): array => [
                    'value' => $case->value,
                    'label' => $case->label(),
                ])
                ->values()
                ->all(),
            'activeStatus' => $status?->value ?? '',
            'search' => $search,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Product::class);

        return Inertia::render('Umkm/Products/Create', [
            'title' => 'Tambah Produk',
            'categories' => Category::query()
                ->active()
                ->ordered()
                ->get(['id', 'name'])
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                ])
                ->values()
                ->all(),
            'units' => self::UNITS,
            'documentTypes' => collect(ProductDocumentType::cases())
                ->map(fn (ProductDocumentType $type): array => [
                    'value' => $type->value,
                    'label' => $type->label(),
                ])
                ->values()
                ->all(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = $this->productService->create(
            profile: $request->user()->umkmProfile,
            data: $request->safe()->except(['images', 'documents']),
            images: $request->file('images', []),
            documents: $request->documentPayload(),
        );

        return redirect()
            ->route('umkm.products.show', $product)
            ->with('success', 'Produk berhasil dibuat sebagai draf. Ajukan verifikasi jika sudah siap.');
    }

    public function show(Request $request, Product $product): Response
    {
        $this->authorize('view', $product);

        abort_if($product->umkm_profile_id !== $request->user()->umkmProfile->id, 403);

        $product->load(['images', 'documents', 'category', 'verifications.actor']);

        return Inertia::render('Umkm/Products/Show', [
            'title' => $product->name,
            'product' => [
                'id' => $product->id,
                'uuid' => $product->uuid,
                'name' => $product->name,
                'sku' => $product->sku,
                'description' => $product->description,
                'price' => (float) $product->price,
                'compare_at_price' => $product->compare_at_price !== null ? (float) $product->compare_at_price : null,
                'stock' => (int) $product->stock,
                'weight' => (int) $product->weight,
                'unit' => $product->unit,
                'views_count' => (int) $product->views_count,
                'category_name' => $product->category?->name ?? '-',
                'status' => [
                    'value' => $product->status->value,
                    'label' => $product->status->label(),
                    'color' => $product->status->color(),
                ],
                'can_update' => $request->user()->can('update', $product),
                'can_submit' => $request->user()->can('submit', $product),
                'can_delete' => $request->user()->can('delete', $product),
                'images' => $product->images->map(fn (ProductImage $image): array => [
                    'id' => $image->id,
                    'url' => $image->url(),
                    'is_primary' => (bool) $image->is_primary,
                ])->values()->all(),
                'documents' => $product->documents->map(fn (ProductDocument $document): array => [
                    'id' => $document->id,
                    'name' => $document->name,
                    'type_label' => $document->type->label(),
                    'file_url' => Storage::disk('public')->url($document->file_path),
                ])->values()->all(),
                'verifications' => $product->verifications->map(fn (ProductVerification $verification): array => [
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

    public function edit(Product $product): Response
    {
        $this->authorize('update', $product);

        $product->load(['images', 'documents']);

        return Inertia::render('Umkm/Products/Edit', [
            'title' => 'Edit Produk',
            'product' => [
                'id' => $product->id,
                'uuid' => $product->uuid,
                'name' => $product->name,
                'sku' => $product->sku,
                'category_id' => $product->category_id,
                'unit' => $product->unit,
                'description' => $product->description,
                'price' => (int) $product->price,
                'compare_at_price' => $product->compare_at_price !== null ? (int) $product->compare_at_price : null,
                'weight' => (int) $product->weight,
                'images' => $product->images->map(fn (ProductImage $image): array => [
                    'id' => $image->id,
                    'url' => $image->url(),
                    'is_primary' => (bool) $image->is_primary,
                ])->values()->all(),
                'documents' => $product->documents->map(fn (ProductDocument $document): array => [
                    'id' => $document->id,
                    'name' => $document->name,
                    'type_label' => $document->type->label(),
                    'file_url' => Storage::disk('public')->url($document->file_path),
                ])->values()->all(),
            ],
            'categories' => Category::query()
                ->active()
                ->ordered()
                ->get(['id', 'name'])
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                ])
                ->values()
                ->all(),
            'units' => self::UNITS,
            'documentTypes' => collect(ProductDocumentType::cases())
                ->map(fn (ProductDocumentType $type): array => [
                    'value' => $type->value,
                    'label' => $type->label(),
                ])
                ->values()
                ->all(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->productService->update(
            product: $product,
            data: $request->safe()->except(['images', 'documents']),
            images: $request->file('images', []),
            documents: $request->documentPayload(),
        );

        return redirect()
            ->route('umkm.products.show', $product)
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);

        $this->productService->delete($product);

        return redirect()
            ->route('umkm.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function submit(Product $product): RedirectResponse
    {
        $this->authorize('submit', $product);

        $this->productService->submit($product);

        return redirect()
            ->route('umkm.products.show', $product)
            ->with('success', 'Produk diajukan untuk verifikasi.');
    }

    public function destroyImage(Request $request, ProductImage $image): RedirectResponse
    {
        $this->authorize('update', $image->product);

        if ($image->product->images()->count() <= 1) {
            return back()->withErrors(['images' => 'Produk harus memiliki minimal satu gambar.']);
        }

        $this->productService->deleteImage($image);

        return back()->with('success', 'Gambar berhasil dihapus.');
    }

    public function setPrimaryImage(Request $request, ProductImage $image): RedirectResponse
    {
        $this->authorize('update', $image->product);

        $this->productService->setPrimaryImage($image);

        return back()->with('success', 'Gambar utama berhasil diatur.');
    }

    public function destroyDocument(Request $request, ProductDocument $document): RedirectResponse
    {
        $this->authorize('update', $document->product);

        $this->productService->deleteDocument($document);

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}

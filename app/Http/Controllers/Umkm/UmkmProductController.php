<?php

declare(strict_types=1);

namespace App\Http\Controllers\Umkm;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Umkm\StoreProductRequest;
use App\Http\Requests\Umkm\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDocument;
use App\Models\ProductImage;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UmkmProductController extends Controller
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly ProductService $productService,
    ) {}

    public function index(Request $request): View
    {
        $status = ProductStatus::tryFrom($request->string('status')->toString());

        return view('umkm.products.index', [
            'products' => $this->products->paginateByFilters(
                search: $request->string('q')->toString() ?: null,
                status: $status,
                umkmProfileId: $request->user()->umkmProfile->id,
            ),
            'statuses' => ProductStatus::cases(),
            'activeStatus' => $status,
            'search' => $request->string('q')->toString(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Product::class);

        return view('umkm.products.create', [
            'categories' => Category::query()->active()->ordered()->get(),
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

    public function show(Request $request, Product $product): View
    {
        $this->authorize('view', $product);

        abort_if($product->umkm_profile_id !== $request->user()->umkmProfile->id, 403);

        $product->load(['images', 'documents', 'category', 'verifications.actor']);

        return view('umkm.products.show', ['product' => $product]);
    }

    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        $product->load(['images', 'documents']);

        return view('umkm.products.edit', [
            'product' => $product,
            'categories' => Category::query()->active()->ordered()->get(),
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

<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ProductStatus;
use App\Enums\VerificationAction;
use App\Events\ProductStatusChanged;
use App\Models\Product;
use App\Models\ProductDocument;
use App\Models\ProductImage;
use App\Models\UmkmProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        private readonly FileStorageService $files,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $images
     * @param  array<int, array{type: string, file: UploadedFile}>  $documents
     */
    public function create(UmkmProfile $profile, array $data, array $images = [], array $documents = []): Product
    {
        return DB::transaction(function () use ($profile, $data, $images, $documents): Product {
            $product = $profile->products()->create([
                ...$data,
                'slug' => $this->uniqueSlug($data['name']),
                'sku' => $this->uniqueSku($data['name']),
                'status' => ProductStatus::Draft,
                'stock' => 0,
            ]);

            $this->attachImages($product, $images);
            $this->attachDocuments($product, $documents);

            return $product;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $images
     * @param  array<int, array{type: string, file: UploadedFile}>  $documents
     */
    public function update(Product $product, array $data, array $images = [], array $documents = []): Product
    {
        return DB::transaction(function () use ($product, $data, $images, $documents): Product {
            if (isset($data['name']) && $data['name'] !== $product->name) {
                $data['slug'] = $this->uniqueSlug($data['name']);
            }

            $product->fill($data)->save();

            $this->attachImages($product, $images);
            $this->attachDocuments($product, $documents);

            return $product;
        });
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }

    /**
     * Submit a draft/revised product into the verification queue.
     */
    public function submit(Product $product): Product
    {
        return DB::transaction(function () use ($product): Product {
            $from = $product->status;

            $product->forceFill(['status' => ProductStatus::WaitingVerification])->save();

            $product->verifications()->create([
                'actor_id' => auth()->id(),
                'action' => VerificationAction::Submitted,
                'status_from' => $from->value,
                'status_to' => ProductStatus::WaitingVerification->value,
            ]);

            event(new ProductStatusChanged(
                product: $product,
                action: VerificationAction::Submitted,
                from: $from,
                to: ProductStatus::WaitingVerification,
            ));

            return $product;
        });
    }

    public function deleteImage(ProductImage $image): void
    {
        $this->files->deletePublic($image->path);
        $image->delete();
    }

    public function setPrimaryImage(ProductImage $image): void
    {
        DB::transaction(function () use ($image): void {
            ProductImage::query()
                ->where('product_id', $image->product_id)
                ->update(['is_primary' => false]);

            $image->forceFill(['is_primary' => true, 'sort_order' => 0])->save();
        });
    }

    public function deleteDocument(ProductDocument $document): void
    {
        $this->files->deletePublic($document->file_path);
        $document->delete();
    }

    /**
     * @param  array<int, UploadedFile>  $images
     */
    private function attachImages(Product $product, array $images): void
    {
        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $sortStart = (int) $product->images()->max('sort_order') + 1;

        foreach (array_values($images) as $index => $image) {
            $product->images()->create([
                'path' => $this->files->storePublic($image, 'products/'.$product->id),
                'is_primary' => ! $hasPrimary && $index === 0,
                'sort_order' => $sortStart + $index,
            ]);
        }
    }

    /**
     * @param  array<int, array{type: string, file: UploadedFile}>  $documents
     */
    private function attachDocuments(Product $product, array $documents): void
    {
        foreach ($documents as $document) {
            $product->documents()->create([
                'type' => $document['type'],
                'name' => $document['file']->getClientOriginalName(),
                'file_path' => $this->files->storePublic($document['file'], 'product-documents/'.$product->id),
                'mime_type' => $document['file']->getClientMimeType(),
                'size' => $document['file']->getSize() ?: 0,
            ]);
        }
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;

        while (Product::query()->withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(5));
        }

        return $slug;
    }

    private function uniqueSku(string $name): string
    {
        do {
            $sku = 'SKU-'.Str::upper(Str::substr(Str::slug($name, ''), 0, 6)).'-'.Str::upper(Str::random(4));
        } while (Product::query()->withTrashed()->where('sku', $sku)->exists());

        return $sku;
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Requests\Umkm;

use App\Enums\ProductDocumentType;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Product::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:100', 'max:999999999'],
            'compare_at_price' => ['nullable', 'numeric', 'gt:price', 'max:999999999'],
            'weight' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'unit' => ['required', 'string', 'max:30'],
            'images' => ['required', 'array', 'min:1', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'documents' => ['nullable', 'array', 'max:5'],
            'documents.*.type' => ['required_with:documents.*.file', Rule::enum(ProductDocumentType::class)],
            'documents.*.file' => ['required_with:documents.*.type', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama produk',
            'category_id' => 'kategori',
            'description' => 'deskripsi',
            'price' => 'harga',
            'compare_at_price' => 'harga coret',
            'weight' => 'berat',
            'unit' => 'satuan',
            'images' => 'gambar produk',
            'images.*' => 'gambar produk',
            'documents.*.type' => 'jenis dokumen',
            'documents.*.file' => 'berkas dokumen',
        ];
    }

    /**
     * @return array<int, array{type: string, file: UploadedFile}>
     */
    public function documentPayload(): array
    {
        return collect($this->file('documents', []))
            ->map(function (array $document, int $index): ?array {
                $type = $this->input("documents.$index.type");

                if (! isset($document['file']) || $type === null) {
                    return null;
                }

                return ['type' => $type, 'file' => $document['file']];
            })
            ->filter()
            ->values()
            ->all();
    }
}

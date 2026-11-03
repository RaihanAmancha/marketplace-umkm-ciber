<?php

declare(strict_types=1);

namespace App\Http\Requests\Umkm;

use App\Enums\UmkmDocumentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUmkmDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->umkmProfile !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', Rule::enum(UmkmDocumentType::class)],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'type' => 'jenis dokumen',
            'file' => 'berkas',
        ];
    }
}

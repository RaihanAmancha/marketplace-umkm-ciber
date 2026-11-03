<?php

declare(strict_types=1);

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Http\Requests\Umkm\StoreUmkmDocumentRequest;
use App\Models\UmkmDocument;
use App\Services\UmkmService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UmkmDocumentController extends Controller
{
    public function __construct(private readonly UmkmService $umkmService) {}

    public function store(StoreUmkmDocumentRequest $request): RedirectResponse
    {
        $this->umkmService->uploadDocument(
            profile: $request->user()->umkmProfile,
            type: $request->string('type')->toString(),
            file: $request->file('file'),
        );

        return back()->with('success', 'Dokumen berhasil diunggah dan menunggu verifikasi.');
    }

    public function destroy(Request $request, UmkmDocument $document): RedirectResponse
    {
        abort_if($document->umkm_profile_id !== $request->user()->umkmProfile?->id, 403);

        $this->umkmService->deleteDocument($document);

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}

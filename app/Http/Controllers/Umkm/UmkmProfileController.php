<?php

declare(strict_types=1);

namespace App\Http\Controllers\Umkm;

use App\Enums\UmkmDocumentType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Umkm\UpdateUmkmProfileRequest;
use App\Models\UmkmDocument;
use App\Services\UmkmService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class UmkmProfileController extends Controller
{
    public function __construct(private readonly UmkmService $umkmService) {}

    public function show(Request $request): Response
    {
        $profile = $request->user()->umkmProfile()->with(['documents.verifier'])->firstOrFail();

        return Inertia::render('Umkm/Profile/Show', [
            'title' => 'Profil Usaha',
            'profile' => [
                'id' => $profile->id,
                'uuid' => $profile->uuid,
                'business_name' => $profile->business_name,
                'business_type' => $profile->business_type,
                'description' => $profile->description,
                'nib_number' => $profile->nib_number,
                'address' => $profile->address,
                'city' => $profile->city,
                'province' => $profile->province,
                'postal_code' => $profile->postal_code,
                'phone' => $profile->phone,
                'email' => $profile->email,
                'logo_url' => $profile->logo_path ? Storage::disk('public')->url($profile->logo_path) : null,
                'status' => [
                    'value' => $profile->status->value,
                    'label' => $profile->status->label(),
                    'color' => $profile->status->color(),
                ],
                'approval_notes' => $profile->approval_notes,
                'approved_at_formatted' => $profile->approved_at?->translatedFormat('d F Y'),
                'can_update' => $request->user()->can('update', $profile),
                'documents' => $profile->documents->map(fn (UmkmDocument $document): array => [
                    'id' => $document->id,
                    'type' => [
                        'value' => $document->type->value,
                        'label' => $document->type->label(),
                    ],
                    'name' => $document->name,
                    'size_kb' => number_format($document->size / 1024, 0),
                    'notes' => $document->notes,
                    'status' => [
                        'value' => $document->status->value,
                        'label' => $document->status->label(),
                        'color' => $document->status->color(),
                    ],
                    'file_url' => Storage::disk('public')->url($document->file_path),
                ])->values()->all(),
            ],
            'documentTypes' => collect(UmkmDocumentType::cases())
                ->map(fn (UmkmDocumentType $type): array => [
                    'value' => $type->value,
                    'label' => $type->label(),
                ])
                ->values()
                ->all(),
        ]);
    }

    public function edit(Request $request): Response
    {
        $profile = $request->user()->umkmProfile;

        abort_if($profile === null, 404);

        $this->authorize('update', $profile);

        return Inertia::render('Umkm/Profile/Edit', [
            'title' => 'Edit Profil Usaha',
            'profile' => [
                'business_name' => $profile->business_name,
                'business_type' => $profile->business_type,
                'description' => $profile->description,
                'address' => $profile->address,
                'city' => $profile->city,
                'province' => $profile->province,
                'postal_code' => $profile->postal_code,
                'phone' => $profile->phone,
                'email' => $profile->email,
                'nib_number' => $profile->nib_number,
                'logo_url' => $profile->logo_path ? Storage::disk('public')->url($profile->logo_path) : null,
            ],
            'businessTypes' => ['Kuliner', 'Fashion', 'Kerajinan', 'Kesehatan', 'Agribisnis', 'Jasa', 'Lainnya'],
        ]);
    }

    public function update(UpdateUmkmProfileRequest $request): RedirectResponse
    {
        $this->umkmService->updateProfile(
            profile: $request->user()->umkmProfile,
            data: $request->safe()->except('logo'),
            logo: $request->file('logo'),
        );

        return redirect()
            ->route('umkm.profile.show')
            ->with('success', 'Profil usaha berhasil diperbarui.');
    }
}

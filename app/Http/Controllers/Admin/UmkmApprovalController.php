<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\DocumentStatus;
use App\Enums\UmkmStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UmkmDecisionRequest;
use App\Http\Requests\Admin\VerifyUmkmDocumentRequest;
use App\Models\UmkmDocument;
use App\Models\UmkmProfile;
use App\Repositories\Contracts\UmkmProfileRepositoryInterface;
use App\Services\UmkmService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class UmkmApprovalController extends Controller
{
    public function __construct(
        private readonly UmkmProfileRepositoryInterface $umkmProfiles,
        private readonly UmkmService $umkmService,
    ) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', UmkmProfile::class);

        $search = $request->string('q')->toString();
        $status = UmkmStatus::tryFrom($request->string('status')->toString());

        $profiles = $this->umkmProfiles->paginateByFilters(
            search: $search ?: null,
            status: $status,
        )->through(fn (UmkmProfile $profile): array => [
            'id' => $profile->id,
            'uuid' => $profile->uuid,
            'business_name' => $profile->business_name,
            'city' => $profile->city,
            'owner_name' => $profile->user->name ?? '-',
            'business_type' => $profile->business_type,
            'products_count' => (int) $profile->products_count,
            'created_at_formatted' => $profile->created_at->translatedFormat('d M Y'),
            'status' => [
                'value' => $profile->status->value,
                'label' => $profile->status->label(),
                'color' => $profile->status->color(),
            ],
            'show_url' => route('admin.umkm.show', $profile),
        ]);

        return Inertia::render('Admin/Umkm/Index', [
            'profiles' => $profiles,
            'statuses' => collect(UmkmStatus::cases())->map(fn (UmkmStatus $s): array => [
                'value' => $s->value,
                'label' => $s->label(),
            ])->values()->all(),
            'filters' => [
                'q' => $search,
                'status' => $status?->value ?? '',
            ],
        ]);
    }

    public function show(Request $request, UmkmProfile $profile): Response
    {
        $this->authorize('view', $profile);

        $profile->load(['user', 'documents.verifier', 'approver'])
            ->loadCount('products');

        return Inertia::render('Admin/Umkm/Show', [
            'canApprove' => $request->user()->can('approve', $profile),
            'profile' => [
                'id' => $profile->id,
                'uuid' => $profile->uuid,
                'business_name' => $profile->business_name,
                'business_type' => $profile->business_type,
                'products_count' => (int) $profile->products_count,
                'logo_url' => $profile->logo_path ? Storage::disk('public')->url($profile->logo_path) : null,
                'status' => [
                    'value' => $profile->status->value,
                    'label' => $profile->status->label(),
                    'color' => $profile->status->color(),
                ],
                'owner' => [
                    'name' => $profile->user->name ?? '-',
                    'email' => $profile->user->email ?? '-',
                ],
                'phone' => $profile->phone,
                'email' => $profile->email,
                'address' => $profile->address,
                'city' => $profile->city,
                'province' => $profile->province,
                'postal_code' => $profile->postal_code,
                'nib_number' => $profile->nib_number,
                'description' => $profile->description,
                'approval_notes' => $profile->approval_notes,
                'approver_name' => $profile->approver?->name,
                'documents' => $profile->documents->map(fn (UmkmDocument $document): array => [
                    'id' => $document->id,
                    'type_label' => $document->type->label(),
                    'name' => $document->name,
                    'file_url' => Storage::disk('public')->url($document->file_path),
                    'is_pending' => $document->status === DocumentStatus::Pending,
                    'status' => [
                        'value' => $document->status->value,
                        'label' => $document->status->label(),
                        'color' => $document->status->color(),
                    ],
                ])->values()->all(),
            ],
        ]);
    }

    public function approve(UmkmDecisionRequest $request, UmkmProfile $profile): RedirectResponse
    {
        $this->umkmService->approve($profile, $request->user(), $request->validated('notes'));

        return redirect()
            ->route('admin.umkm.show', $profile)
            ->with('success', 'UMKM "'.$profile->business_name.'" berhasil disetujui.');
    }

    public function reject(UmkmDecisionRequest $request, UmkmProfile $profile): RedirectResponse
    {
        $this->umkmService->reject($profile, $request->user(), $request->validated('notes'));

        return redirect()
            ->route('admin.umkm.show', $profile)
            ->with('success', 'UMKM "'.$profile->business_name.'" ditolak.');
    }

    public function requestRevision(UmkmDecisionRequest $request, UmkmProfile $profile): RedirectResponse
    {
        $this->umkmService->requestRevision($profile, $request->user(), $request->validated('notes'));

        return redirect()
            ->route('admin.umkm.show', $profile)
            ->with('success', 'Permintaan revisi dikirim ke "'.$profile->business_name.'".');
    }

    public function verifyDocument(VerifyUmkmDocumentRequest $request, UmkmDocument $document): RedirectResponse
    {
        $this->umkmService->verifyDocument(
            document: $document,
            verifier: $request->user(),
            status: DocumentStatus::from($request->validated('status')),
            notes: $request->validated('notes'),
        );

        return back()->with('success', 'Status dokumen berhasil diperbarui.');
    }
}

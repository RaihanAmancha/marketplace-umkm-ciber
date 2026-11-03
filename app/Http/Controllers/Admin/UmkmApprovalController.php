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
use Illuminate\View\View;

class UmkmApprovalController extends Controller
{
    public function __construct(
        private readonly UmkmProfileRepositoryInterface $umkmProfiles,
        private readonly UmkmService $umkmService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', UmkmProfile::class);

        $status = UmkmStatus::tryFrom($request->string('status')->toString());

        return view('admin.umkm.index', [
            'profiles' => $this->umkmProfiles->paginateByFilters(
                search: $request->string('q')->toString() ?: null,
                status: $status,
            ),
            'statuses' => UmkmStatus::cases(),
            'activeStatus' => $status,
            'search' => $request->string('q')->toString(),
        ]);
    }

    public function show(UmkmProfile $profile): View
    {
        $this->authorize('view', $profile);

        $profile->load(['user', 'documents.verifier', 'approver'])
            ->loadCount('products');

        return view('admin.umkm.show', ['profile' => $profile]);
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

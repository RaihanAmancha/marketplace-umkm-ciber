<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerificationDecisionRequest;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\ProductVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class VerificationController extends Controller
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly ProductVerificationService $verificationService,
    ) {}

    public function index(Request $request): Response
    {
        $search = $request->string('q')->toString();

        $products = $this->products->paginateByFilters(
            search: $search ?: null,
            status: ProductStatus::WaitingVerification,
        )->through(fn (Product $product): array => [
            'id' => $product->id,
            'uuid' => $product->uuid,
            'name' => $product->name,
            'sku' => $product->sku,
            'primary_image_url' => $product->primaryImageUrl(),
            'umkm_name' => $product->umkmProfile->business_name ?? '-',
            'category_name' => $product->category->name ?? '-',
            'price' => (float) $product->price,
            'submitted_ago' => $product->updated_at->diffForHumans(),
            'review_url' => route('admin.verifications.show', $product),
        ]);

        return Inertia::render('Admin/Verifications/Index', [
            'products' => $products,
            'filters' => [
                'q' => $search,
            ],
        ]);
    }

    public function show(Request $request, Product $product): Response
    {
        $product->load([
            'umkmProfile.user',
            'umkmProfile.documents',
            'category',
            'images',
            'documents',
            'verifications.actor',
        ]);

        return Inertia::render('Admin/Verifications/Show', [
            'canVerify' => $request->user()->can('verify', $product),
            'product' => [
                'id' => $product->id,
                'uuid' => $product->uuid,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => (float) $product->price,
                'weight' => (int) $product->weight,
                'unit' => $product->unit,
                'description' => $product->description,
                'category_name' => $product->category->name ?? '-',
                'status' => [
                    'value' => $product->status->value,
                    'label' => $product->status->label(),
                    'color' => $product->status->color(),
                ],
                'images' => $product->images->map(fn ($image): array => [
                    'id' => $image->id,
                    'url' => $image->url(),
                ])->values()->all(),
                'documents' => $product->documents->map(fn ($document): array => [
                    'id' => $document->id,
                    'type_label' => $document->type->label(),
                    'file_url' => Storage::disk('public')->url($document->file_path),
                ])->values()->all(),
                'umkm_profile' => [
                    'id' => $product->umkmProfile->id,
                    'uuid' => $product->umkmProfile->uuid,
                    'business_name' => $product->umkmProfile->business_name,
                    'city' => $product->umkmProfile->city,
                    'province' => $product->umkmProfile->province,
                    'show_url' => route('admin.umkm.show', $product->umkmProfile),
                    'documents' => $product->umkmProfile->documents->map(fn ($document): array => [
                        'id' => $document->id,
                        'type_label' => $document->type->label(),
                        'file_url' => Storage::disk('public')->url($document->file_path),
                        'status' => [
                            'value' => $document->status->value,
                            'label' => $document->status->label(),
                            'color' => $document->status->color(),
                        ],
                    ])->values()->all(),
                ],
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

    public function approve(VerificationDecisionRequest $request, Product $product): RedirectResponse
    {
        $this->verificationService->approve($product, $request->user(), $request->validated('notes'));

        return redirect()
            ->route('admin.verifications.index')
            ->with('success', 'Produk "'.$product->name.'" disetujui dan menunggu pengiriman ke DC.');
    }

    public function reject(VerificationDecisionRequest $request, Product $product): RedirectResponse
    {
        $this->verificationService->reject($product, $request->user(), $request->validated('notes'));

        return redirect()
            ->route('admin.verifications.index')
            ->with('success', 'Produk "'.$product->name.'" ditolak.');
    }

    public function requestRevision(VerificationDecisionRequest $request, Product $product): RedirectResponse
    {
        $this->verificationService->requestRevision($product, $request->user(), $request->validated('notes'));

        return redirect()
            ->route('admin.verifications.index')
            ->with('success', 'Permintaan revisi untuk "'.$product->name.'" dikirim.');
    }
}

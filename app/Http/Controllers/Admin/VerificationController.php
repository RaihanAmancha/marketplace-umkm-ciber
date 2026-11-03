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
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly ProductVerificationService $verificationService,
    ) {}

    public function index(Request $request): View
    {
        return view('admin.verifications.index', [
            'products' => $this->products->paginateByFilters(
                search: $request->string('q')->toString() ?: null,
                status: ProductStatus::WaitingVerification,
            ),
            'search' => $request->string('q')->toString(),
        ]);
    }

    public function show(Product $product): View
    {
        $product->load([
            'umkmProfile.user',
            'umkmProfile.documents',
            'category',
            'images',
            'documents',
            'verifications.actor',
        ]);

        return view('admin.verifications.show', ['product' => $product]);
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

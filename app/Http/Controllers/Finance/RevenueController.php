<?php

declare(strict_types=1);

namespace App\Http\Controllers\Finance;

use App\Enums\RevenueStatus;
use App\Http\Controllers\Controller;
use App\Models\Revenue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RevenueController extends Controller
{
    public function index(Request $request): Response
    {
        $status = RevenueStatus::tryFrom($request->string('status')->toString());

        $paginator = Revenue::query()
            ->with(['order', 'umkmProfile'])
            ->when($status, fn (Builder $query, RevenueStatus $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Finance/Revenues/Index', [
            'title' => 'Pendapatan UMKM',
            'revenues' => $this->serializePaginator($paginator, fn (Revenue $revenue): array => [
                'id' => $revenue->id,
                'umkm_name' => $revenue->umkmProfile?->business_name ?? '-',
                'order_number' => $revenue->order?->order_number ?? '-',
                'gross_amount' => (float) $revenue->gross_amount,
                'platform_fee' => (float) $revenue->platform_fee,
                'net_amount' => (float) $revenue->net_amount,
                'status' => [
                    'value' => $revenue->status->value,
                    'label' => $revenue->status->label(),
                    'color' => $revenue->status->color(),
                ],
                'is_pending' => $revenue->status === RevenueStatus::Pending,
                'settled_at_formatted' => $revenue->settled_at?->translatedFormat('d M Y'),
            ]),
            'pendingTotal' => (float) Revenue::query()->where('status', RevenueStatus::Pending)->sum('net_amount'),
            'settledTotal' => (float) Revenue::query()->where('status', RevenueStatus::Settled)->sum('net_amount'),
            'statuses' => collect(RevenueStatus::cases())->map(fn (RevenueStatus $case): array => [
                'value' => $case->value,
                'label' => $case->label(),
            ])->values()->all(),
            'activeStatus' => $status?->value ?? '',
        ]);
    }

    public function settle(Request $request, Revenue $revenue): RedirectResponse
    {
        abort_unless($revenue->status === RevenueStatus::Pending, 422, 'Pendapatan ini sudah dicairkan.');

        $revenue->forceFill([
            'status' => RevenueStatus::Settled,
            'settled_at' => now(),
        ])->save();

        return back()->with(
            'success',
            'Pendapatan '.rupiah($revenue->net_amount).' untuk '.$revenue->umkmProfile->business_name.' ditandai sudah dicairkan.'
        );
    }
}

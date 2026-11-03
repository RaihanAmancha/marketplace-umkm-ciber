<?php

declare(strict_types=1);

namespace App\Http\Controllers\Finance;

use App\Enums\RevenueStatus;
use App\Http\Controllers\Controller;
use App\Models\Revenue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RevenueController extends Controller
{
    public function index(Request $request): View
    {
        $status = RevenueStatus::tryFrom($request->string('status')->toString());

        return view('finance.revenues.index', [
            'revenues' => Revenue::query()
                ->with(['order', 'umkmProfile'])
                ->when($status, fn (Builder $query, RevenueStatus $status) => $query->where('status', $status))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'pendingTotal' => (float) Revenue::query()->where('status', RevenueStatus::Pending)->sum('net_amount'),
            'settledTotal' => (float) Revenue::query()->where('status', RevenueStatus::Settled)->sum('net_amount'),
            'statuses' => RevenueStatus::cases(),
            'activeStatus' => $status,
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

<?php

declare(strict_types=1);

namespace App\Http\Controllers\Umkm;

use App\Enums\RevenueStatus;
use App\Http\Controllers\Controller;
use App\Models\Revenue;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UmkmRevenueController extends Controller
{
    public function index(Request $request): Response
    {
        $profile = $request->user()->umkmProfile;

        $revenues = $profile->revenues()
            ->with('order')
            ->latest()
            ->paginate(15)
            ->through(fn (Revenue $revenue): array => [
                'id' => $revenue->id,
                'order_number' => $revenue->order->order_number,
                'created_at_formatted' => $revenue->created_at->translatedFormat('d M Y'),
                'gross_amount' => (float) $revenue->gross_amount,
                'platform_fee' => (float) $revenue->platform_fee,
                'net_amount' => (float) $revenue->net_amount,
                'status' => [
                    'value' => $revenue->status->value,
                    'label' => $revenue->status->label(),
                    'color' => $revenue->status->color(),
                ],
            ]);

        return Inertia::render('Umkm/Revenues/Index', [
            'title' => 'Pendapatan',
            'revenues' => $revenues,
            'pendingTotal' => (float) $profile->revenues()
                ->where('status', RevenueStatus::Pending)
                ->sum('net_amount'),
            'settledTotal' => (float) $profile->revenues()
                ->where('status', RevenueStatus::Settled)
                ->sum('net_amount'),
        ]);
    }
}

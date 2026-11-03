<?php

declare(strict_types=1);

namespace App\Http\Controllers\Umkm;

use App\Enums\RevenueStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UmkmRevenueController extends Controller
{
    public function index(Request $request): View
    {
        $profile = $request->user()->umkmProfile;

        return view('umkm.revenues.index', [
            'revenues' => $profile->revenues()
                ->with('order')
                ->latest()
                ->paginate(15),
            'pendingTotal' => (float) $profile->revenues()
                ->where('status', RevenueStatus::Pending)
                ->sum('net_amount'),
            'settledTotal' => (float) $profile->revenues()
                ->where('status', RevenueStatus::Settled)
                ->sum('net_amount'),
        ]);
    }
}

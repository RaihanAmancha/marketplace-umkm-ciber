<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}

    /**
     * Redirect the authenticated user to the dashboard for their role.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        return redirect()->route(match ($request->user()->roleEnum()) {
            UserRole::SuperAdmin, UserRole::WebsiteAdmin => 'admin.dashboard',
            UserRole::Chairman => 'chairman.dashboard',
            UserRole::Finance => 'finance.dashboard',
            UserRole::DcOfficer => 'dc.dashboard',
            UserRole::UmkmMember => 'umkm.dashboard',
            UserRole::Customer => 'orders.index',
        });
    }

    public function admin(Request $request): View
    {
        $stats = $this->dashboard->adminStats();

        if ($request->user()->isSuperAdmin()) {
            $stats = array_merge($stats, $this->dashboard->superAdminExtras());
        }

        return view('admin.dashboard', $stats);
    }

    public function finance(): View
    {
        return view('finance.dashboard', $this->dashboard->financeStats());
    }

    public function dc(): View
    {
        return view('dc.dashboard', $this->dashboard->dcStats());
    }

    public function chairman(): View
    {
        return view('chairman.dashboard', $this->dashboard->chairmanStats());
    }
}

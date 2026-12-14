<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ProductStatus;
use App\Enums\UserRole;
use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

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

    public function admin(Request $request): Response
    {
        $stats = $this->dashboard->adminStats();

        if ($request->user()->isSuperAdmin()) {
            $stats = array_merge($stats, $this->dashboard->superAdminExtras());
        }

        return Inertia::render('Admin/Dashboard', [
            'title' => 'Dashboard Admin',
            'todayLabel' => now()->translatedFormat('l, d F Y'),
            'umkmPending' => (int) $stats['umkmPending'],
            'umkmApproved' => (int) $stats['umkmApproved'],
            'productsWaiting' => (int) $stats['productsWaiting'],
            'productsPublished' => (int) $stats['productsPublished'],
            'ordersPendingPayment' => isset($stats['ordersPendingPayment']) ? (int) $stats['ordersPendingPayment'] : null,
            'ordersProcessing' => isset($stats['ordersProcessing']) ? (int) $stats['ordersProcessing'] : null,
            'incomeThisMonth' => isset($stats['incomeThisMonth']) ? (float) $stats['incomeThisMonth'] : null,
            'paymentsWaiting' => isset($stats['paymentsWaiting']) ? (int) $stats['paymentsWaiting'] : null,
            'recentProducts' => $stats['recentProducts']->map(fn ($product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'umkm_name' => $product->umkmProfile->business_name ?? '-',
                'time_ago' => $product->created_at->diffForHumans(),
                'review_url' => route('admin.verifications.show', $product),
            ])->values()->all(),
            'recentUmkm' => $stats['recentUmkm']->map(fn ($profile): array => [
                'id' => $profile->id,
                'business_name' => $profile->business_name,
                'owner_name' => $profile->user->name ?? '-',
                'time_ago' => $profile->created_at->diffForHumans(),
                'status' => [
                    'label' => $profile->status->label(),
                    'color' => $profile->status->color(),
                ],
                'show_url' => route('admin.umkm.show', $profile),
            ])->values()->all(),
            'productStatusSegments' => collect($stats['productStatusCounts'])->map(function ($total, $status): array {
                $enum = ProductStatus::from((string) $status);

                return [
                    'label' => $enum->label(),
                    'value' => (int) $total,
                    'color' => $enum->color(),
                ];
            })->values()->all(),
            'recentActivity' => $stats['recentActivity']->map(fn ($log): array => [
                'id' => $log->id,
                'description' => $log->description,
                'actor_name' => $log->user->name ?? 'Sistem',
                'time_ago' => $log->created_at->diffForHumans(),
            ])->values()->all(),
        ]);
    }

    public function finance(): Response
    {
        $stats = $this->dashboard->financeStats();

        return Inertia::render('Finance/Dashboard', [
            'title' => 'Dashboard Keuangan',
            'incomeTotal' => (float) $stats['incomeTotal'],
            'incomeToday' => (float) $stats['incomeToday'],
            'incomeThisMonth' => (float) $stats['incomeThisMonth'],
            'paymentsWaiting' => (int) $stats['paymentsWaiting'],
            'revenuePendingTotal' => (float) $stats['revenuePendingTotal'],
            'dailyIncome' => collect($stats['dailyIncome'])->values()->map(fn ($day): array => [
                'date' => Carbon::parse($day->date)->translatedFormat('d M Y'),
                'short' => Carbon::parse($day->date)->translatedFormat('d M'),
                'total' => (float) $day->total,
            ])->all(),
            'recentPayments' => $stats['recentPayments']->map(fn ($payment): array => [
                'id' => $payment->id,
                'order_number' => $payment->order->order_number ?? '-',
                'user_name' => $payment->user->name ?? '-',
                'amount' => (float) $payment->amount,
                'uploaded_ago' => $payment->proof_uploaded_at?->diffForHumans() ?? '-',
                'show_url' => route('finance.payments.show', $payment),
            ])->values()->all(),
            'recentTransactions' => $stats['recentTransactions']->map(fn ($transaction): array => [
                'id' => $transaction->id,
                'transaction_number' => $transaction->transaction_number,
                'description' => $transaction->description,
                'type' => $transaction->type->value,
                'amount' => (float) $transaction->amount,
                'date_formatted' => $transaction->transaction_date->translatedFormat('d M Y'),
            ])->values()->all(),
        ]);
    }

    public function dc(): Response
    {
        $stats = $this->dashboard->dcStats();

        return Inertia::render('Dc/Dashboard', [
            'title' => 'Dashboard Distribution Center',
            'todayLabel' => now()->translatedFormat('l, d F Y'),
            'totalInventory' => (int) $stats['totalInventory'],
            'awaitingDelivery' => (int) $stats['awaitingDelivery'],
            'ordersProcessing' => (int) $stats['ordersProcessing'],
            'incomingToday' => (int) $stats['incomingToday'],
            'outgoingToday' => (int) $stats['outgoingToday'],
            'lowStock' => $stats['lowStock']->map(fn ($inventory): array => [
                'id' => $inventory->id,
                'product_name' => $inventory->product->name,
                'product_sku' => $inventory->product->sku,
                'warehouse_name' => $inventory->warehouse->name,
                'quantity' => (int) $inventory->quantity,
                'adjust_url' => route('dc.inventories.adjust', $inventory),
            ])->values()->all(),
            'upcomingSchedules' => $stats['upcomingSchedules']->map(fn ($schedule): array => [
                'id' => $schedule->id,
                'title' => $schedule->title,
                'destination' => $schedule->destination,
                'warehouse_name' => $schedule->warehouse?->name,
                'scheduled_date_formatted' => $schedule->scheduled_date->translatedFormat('d M Y'),
                'show_url' => route('dc.schedules.show', $schedule),
            ])->values()->all(),
        ]);
    }

    public function chairman(): Response
    {
        $stats = $this->dashboard->chairmanStats();

        return Inertia::render('Chairman/Dashboard', [
            'title' => 'Dashboard Ketua',
            'todayLabel' => now()->translatedFormat('l, d F Y'),
            'umkmTotal' => (int) $stats['umkmTotal'],
            'productsPublished' => (int) $stats['productsPublished'],
            'salesThisMonth' => (float) $stats['salesThisMonth'],
            'ordersCompleted' => (int) $stats['ordersCompleted'],
            'incomeTotal' => (float) $stats['incomeTotal'],
            'dailyIncome' => collect($stats['dailyIncome'])->values()->map(fn ($day): array => [
                'date' => Carbon::parse($day->date)->translatedFormat('d M Y'),
                'short' => Carbon::parse($day->date)->translatedFormat('d M'),
                'total' => (float) $day->total,
            ])->all(),
            'topUmkm' => $stats['topUmkm']->map(fn ($row): array => [
                'umkm_profile_id' => $row->umkm_profile_id,
                'business_name' => $row->umkmProfile->business_name ?? '-',
                'total_net' => (float) $row->total_net,
            ])->values()->all(),
        ]);
    }
}

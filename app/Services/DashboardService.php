<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\RevenueStatus;
use App\Enums\ScheduleStatus;
use App\Enums\TransactionType;
use App\Enums\UmkmStatus;
use App\Enums\UserRole;
use App\Models\DistributionSchedule;
use App\Models\IncomingGood;
use App\Models\OutgoingGood;
use App\Models\Revenue;
use App\Models\UmkmProfile;
use App\Models\User;
use App\Repositories\Contracts\FinancialTransactionRepositoryInterface;
use App\Repositories\Contracts\InventoryRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\UmkmProfileRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;

class DashboardService
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly UmkmProfileRepositoryInterface $umkmProfiles,
        private readonly ProductRepositoryInterface $products,
        private readonly OrderRepositoryInterface $orders,
        private readonly PaymentRepositoryInterface $payments,
        private readonly InventoryRepositoryInterface $inventories,
        private readonly FinancialTransactionRepositoryInterface $transactions,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function adminStats(): array
    {
        return [
            'umkmPending' => $this->umkmProfiles->countByStatus(UmkmStatus::Pending),
            'umkmApproved' => $this->umkmProfiles->countByStatus(UmkmStatus::Approved),
            'productsWaiting' => $this->products->countByStatus(ProductStatus::WaitingVerification),
            'productsPublished' => $this->products->countByStatus(ProductStatus::Published),
            'totalCustomers' => $this->users->countByRole(UserRole::Customer),
            'totalUmkmMembers' => $this->users->countByRole(UserRole::UmkmMember),
            'recentUmkm' => UmkmProfile::query()->with('user')->latest()->limit(5)->get(),
            'recentProducts' => $this->products->query()
                ->with(['umkmProfile', 'category'])
                ->where('status', ProductStatus::WaitingVerification)
                ->latest()
                ->limit(5)
                ->get(),
            'recentActivity' => \App\Models\AuditLog::query()
                ->with('user')
                ->latest()
                ->limit(8)
                ->get(),
            'productStatusCounts' => $this->products->query()
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function financeStats(): array
    {
        $today = now()->startOfDay();
        $monthStart = now()->startOfMonth();

        return [
            'paymentsWaiting' => $this->payments->countByStatus(PaymentStatus::WaitingVerification),
            'incomeToday' => $this->transactions->sumByType(TransactionType::Income, $today, now()),
            'incomeThisMonth' => $this->transactions->sumByType(TransactionType::Income, $monthStart, now()),
            'incomeTotal' => $this->transactions->sumByType(TransactionType::Income),
            'revenuePendingTotal' => (float) Revenue::query()
                ->where('status', RevenueStatus::Pending)
                ->sum('net_amount'),
            'recentPayments' => $this->payments->query()
                ->with(['order', 'user'])
                ->where('status', PaymentStatus::WaitingVerification)
                ->oldest('proof_uploaded_at')
                ->limit(5)
                ->get(),
            'dailyIncome' => $this->transactions->dailyIncomeTotals(now()->subDays(29)->startOfDay(), now()),
            'recentTransactions' => $this->transactions->query()
                ->with('order')
                ->latest()
                ->limit(6)
                ->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function dcStats(): array
    {
        return [
            'totalInventory' => $this->inventories->totalQuantity(),
            'lowStock' => $this->inventories->lowStock(),
            'incomingToday' => IncomingGood::query()->whereDate('received_at', now())->count(),
            'outgoingToday' => OutgoingGood::query()->whereDate('released_at', now())->count(),
            'awaitingDelivery' => $this->products->countByStatus(ProductStatus::WaitingDelivery),
            'ordersProcessing' => $this->orders->countByStatus(OrderStatus::Processing),
            'upcomingSchedules' => DistributionSchedule::query()
                ->with('warehouse')
                ->where('status', ScheduleStatus::Scheduled)
                ->whereDate('scheduled_date', '>=', now())
                ->orderBy('scheduled_date')
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function chairmanStats(): array
    {
        $monthStart = now()->startOfMonth();

        return [
            'umkmTotal' => $this->umkmProfiles->countByStatus(UmkmStatus::Approved),
            'productsPublished' => $this->products->countByStatus(ProductStatus::Published),
            'salesThisMonth' => $this->orders->sumRevenueBetween($monthStart, now()),
            'ordersCompleted' => $this->orders->countByStatus(OrderStatus::Completed),
            'incomeTotal' => $this->transactions->sumByType(TransactionType::Income),
            'dailyIncome' => $this->transactions->dailyIncomeTotals(now()->subDays(29)->startOfDay(), now()),
            'topUmkm' => Revenue::query()
                ->selectRaw('umkm_profile_id, SUM(net_amount) as total_net')
                ->groupBy('umkm_profile_id')
                ->orderByDesc('total_net')
                ->with('umkmProfile')
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function umkmStats(User $user): array
    {
        $profile = $user->umkmProfile;

        if ($profile === null) {
            return [
                'profile' => null,
                'productCounts' => [],
                'salesTotal' => 0.0,
                'revenuePending' => 0.0,
                'recentSales' => collect(),
            ];
        }

        $productCounts = $profile->products()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'profile' => $profile,
            'productCounts' => $productCounts,
            'productsTotal' => (int) $productCounts->sum(),
            'salesTotal' => (float) $profile->orderItems()
                ->whereHas('order', fn ($query) => $query->whereNotNull('paid_at'))
                ->sum('subtotal'),
            'revenuePending' => (float) $profile->revenues()
                ->where('status', RevenueStatus::Pending)
                ->sum('net_amount'),
            'revenueSettled' => (float) $profile->revenues()
                ->where('status', RevenueStatus::Settled)
                ->sum('net_amount'),
            'recentSales' => $profile->orderItems()
                ->with(['order', 'product'])
                ->whereHas('order', fn ($query) => $query->whereNotNull('paid_at'))
                ->latest()
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * Aggregate stats for the super-admin home (system-wide view).
     *
     * @return array<string, mixed>
     */
    public function superAdminExtras(): array
    {
        return [
            'ordersPendingPayment' => $this->orders->countByStatus(OrderStatus::PendingPayment),
            'ordersProcessing' => $this->orders->countByStatus(OrderStatus::Processing),
            'incomeThisMonth' => $this->transactions->sumByType(TransactionType::Income, now()->startOfMonth(), now()),
            'paymentsWaiting' => $this->payments->countByStatus(PaymentStatus::WaitingVerification),
        ];
    }
}

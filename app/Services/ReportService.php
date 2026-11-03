<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ProductStatus;
use App\Enums\StockMovementType;
use App\Enums\TransactionType;
use App\Enums\UmkmStatus;
use App\Enums\VerificationAction;
use App\Models\DistributionSchedule;
use App\Models\FinancialTransaction;
use App\Models\IncomingGood;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OutgoingGood;
use App\Models\Product;
use App\Models\ProductVerification;
use App\Models\StockMovement;
use App\Models\UmkmProfile;
use Illuminate\Support\Carbon;

/**
 * Builds the datasets for all six reports. Every method returns a uniform
 * structure: summary cards, table rows, and the export definition
 * (headings + row mapper) shared by the PDF and Excel exporters.
 */
class ReportService
{
    /**
     * @return array<string, mixed>
     */
    public function sales(Carbon $from, Carbon $until): array
    {
        $orders = Order::query()
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$from->startOfDay(), $until->endOfDay()])
            ->with(['user', 'items'])
            ->orderBy('paid_at')
            ->get();

        return [
            'title' => 'Laporan Penjualan',
            'period' => ['from' => $from, 'until' => $until],
            'summary' => [
                'Jumlah Pesanan' => (string) $orders->count(),
                'Total Produk Terjual' => (string) $orders->sum(fn (Order $order): int => $order->totalQuantity()),
                'Total Penjualan' => rupiah($orders->sum('total')),
            ],
            'rows' => $orders,
            'headings' => ['No. Pesanan', 'Tanggal Bayar', 'Pelanggan', 'Jumlah Item', 'Total', 'Status'],
            'exportRows' => $orders->map(static fn (Order $order): array => [
                $order->order_number,
                $order->paid_at->format('d/m/Y H:i'),
                $order->user->name,
                $order->totalQuantity(),
                (float) $order->total,
                $order->status->label(),
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function financial(Carbon $from, Carbon $until): array
    {
        $transactions = FinancialTransaction::query()
            ->whereBetween('transaction_date', [$from->toDateString(), $until->toDateString()])
            ->with(['order', 'payment'])
            ->orderBy('transaction_date')
            ->get();

        $income = (float) $transactions->where('type', TransactionType::Income)->sum('amount');
        $expense = (float) $transactions->where('type', TransactionType::Expense)->sum('amount');

        return [
            'title' => 'Laporan Keuangan',
            'period' => ['from' => $from, 'until' => $until],
            'summary' => [
                'Total Pemasukan' => rupiah($income),
                'Total Pengeluaran' => rupiah($expense),
                'Saldo Bersih' => rupiah($income - $expense),
            ],
            'rows' => $transactions,
            'headings' => ['No. Transaksi', 'Tanggal', 'Jenis', 'Kategori', 'Deskripsi', 'Nominal'],
            'exportRows' => $transactions->map(static fn (FinancialTransaction $trx): array => [
                $trx->transaction_number,
                $trx->transaction_date->format('d/m/Y'),
                $trx->type->label(),
                $trx->category,
                $trx->description,
                (float) $trx->amount,
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function warehouse(Carbon $from, Carbon $until): array
    {
        $inventories = Inventory::query()
            ->with(['product.umkmProfile', 'warehouse'])
            ->orderBy('warehouse_id')
            ->get();

        $movementsIn = (int) StockMovement::query()
            ->where('type', StockMovementType::In)
            ->whereBetween('created_at', [$from->startOfDay(), $until->endOfDay()])
            ->sum('quantity');

        $movementsOut = (int) abs((int) StockMovement::query()
            ->where('type', StockMovementType::Out)
            ->whereBetween('created_at', [$from->startOfDay(), $until->endOfDay()])
            ->sum('quantity'));

        return [
            'title' => 'Laporan Gudang',
            'period' => ['from' => $from, 'until' => $until],
            'summary' => [
                'Total Stok Gudang' => (string) $inventories->sum('quantity'),
                'Barang Masuk (periode)' => (string) $movementsIn,
                'Barang Keluar (periode)' => (string) $movementsOut,
                'Item di Bawah Stok Aman' => (string) $inventories->filter(fn (Inventory $inv): bool => $inv->isBelowSafetyStock())->count(),
            ],
            'rows' => $inventories,
            'headings' => ['SKU', 'Produk', 'UMKM', 'Gudang', 'Lokasi Rak', 'Stok', 'Stok Aman'],
            'exportRows' => $inventories->map(static fn (Inventory $inv): array => [
                $inv->product->sku,
                $inv->product->name,
                $inv->product->umkmProfile->business_name,
                $inv->warehouse->name,
                $inv->rack_location ?? '-',
                $inv->quantity,
                $inv->safety_stock,
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function distribution(Carbon $from, Carbon $until): array
    {
        $outgoing = OutgoingGood::query()
            ->whereBetween('released_at', [$from->startOfDay(), $until->endOfDay()])
            ->with(['product', 'warehouse', 'order', 'releaser'])
            ->orderBy('released_at')
            ->get();

        $incomingCount = IncomingGood::query()
            ->whereBetween('received_at', [$from->startOfDay(), $until->endOfDay()])
            ->count();

        $schedules = DistributionSchedule::query()
            ->whereBetween('scheduled_date', [$from->toDateString(), $until->toDateString()])
            ->count();

        return [
            'title' => 'Laporan Distribusi',
            'period' => ['from' => $from, 'until' => $until],
            'summary' => [
                'Barang Keluar' => (string) $outgoing->count(),
                'Total Kuantitas Keluar' => (string) $outgoing->sum('quantity'),
                'Barang Masuk' => (string) $incomingCount,
                'Jadwal Distribusi' => (string) $schedules,
            ],
            'rows' => $outgoing,
            'headings' => ['Kode', 'Tanggal', 'Produk', 'Jumlah', 'Tujuan', 'No. Pesanan', 'Petugas'],
            'exportRows' => $outgoing->map(static fn (OutgoingGood $og): array => [
                $og->code,
                $og->released_at->format('d/m/Y H:i'),
                $og->product->name,
                $og->quantity,
                $og->destination ?? '-',
                $og->order?->order_number ?? '-',
                $og->releaser->name,
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function verification(Carbon $from, Carbon $until): array
    {
        $verifications = ProductVerification::query()
            ->whereBetween('created_at', [$from->startOfDay(), $until->endOfDay()])
            ->with(['product.umkmProfile', 'actor'])
            ->orderBy('created_at')
            ->get();

        return [
            'title' => 'Laporan Verifikasi Produk',
            'period' => ['from' => $from, 'until' => $until],
            'summary' => [
                'Total Aktivitas' => (string) $verifications->count(),
                'Disetujui' => (string) $verifications->where('action', VerificationAction::Approved)->count(),
                'Ditolak' => (string) $verifications->where('action', VerificationAction::Rejected)->count(),
                'Revisi' => (string) $verifications->where('action', VerificationAction::Revision)->count(),
                'Menunggu Verifikasi (saat ini)' => (string) Product::query()->where('status', ProductStatus::WaitingVerification)->count(),
            ],
            'rows' => $verifications,
            'headings' => ['Tanggal', 'Produk', 'UMKM', 'Aksi', 'Dari', 'Menjadi', 'Petugas', 'Catatan'],
            'exportRows' => $verifications->map(static fn (ProductVerification $verification): array => [
                $verification->created_at->format('d/m/Y H:i'),
                $verification->product->name,
                $verification->product->umkmProfile->business_name,
                $verification->action->label(),
                $verification->status_from !== null ? ProductStatus::from($verification->status_from)->label() : '-',
                ProductStatus::from($verification->status_to)->label(),
                $verification->actor?->name ?? 'Sistem',
                $verification->notes ?? '-',
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function umkm(Carbon $from, Carbon $until): array
    {
        $profiles = UmkmProfile::query()
            ->with('user')
            ->withCount('products')
            ->orderBy('business_name')
            ->get();

        $salesByUmkm = OrderItem::query()
            ->selectRaw('umkm_profile_id, SUM(subtotal) as total_sales, SUM(quantity) as total_quantity')
            ->whereHas('order', function ($query) use ($from, $until): void {
                $query->whereNotNull('paid_at')
                    ->whereBetween('paid_at', [$from->startOfDay(), $until->endOfDay()]);
            })
            ->groupBy('umkm_profile_id')
            ->get()
            ->keyBy('umkm_profile_id');

        return [
            'title' => 'Laporan UMKM',
            'period' => ['from' => $from, 'until' => $until],
            'summary' => [
                'Total UMKM' => (string) $profiles->count(),
                'UMKM Aktif (approved)' => (string) $profiles->where('status', UmkmStatus::Approved)->count(),
                'Menunggu Persetujuan' => (string) $profiles->where('status', UmkmStatus::Pending)->count(),
            ],
            'rows' => $profiles,
            'salesByUmkm' => $salesByUmkm,
            'headings' => ['Nama Usaha', 'Pemilik', 'Jenis Usaha', 'Status', 'Jumlah Produk', 'Qty Terjual (periode)', 'Penjualan (periode)'],
            'exportRows' => $profiles->map(static function (UmkmProfile $profile) use ($salesByUmkm): array {
                $sales = $salesByUmkm->get($profile->id);

                return [
                    $profile->business_name,
                    $profile->user->name,
                    $profile->business_type,
                    $profile->status->label(),
                    $profile->products_count,
                    (int) ($sales->total_quantity ?? 0),
                    (float) ($sales->total_sales ?? 0),
                ];
            })->all(),
        ];
    }
}

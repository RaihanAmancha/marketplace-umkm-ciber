<x-layouts.app title="Pendapatan UMKM">
    <div class="mb-6 grid gap-4 sm:grid-cols-2">
        <x-stat-card title="Belum Dicairkan" :value="rupiah($pendingTotal)" icon="clock" color="amber" />
        <x-stat-card title="Sudah Dicairkan" :value="rupiah($settledTotal)" icon="check-badge" color="sky" />
    </div>

    <form method="GET" action="{{ route('finance.revenues.index') }}" class="mb-4 flex items-center gap-2">
        <select name="status" onchange="this.form.submit()" class="form-input !w-auto">
            <option value="">Semua Status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected($activeStatus === $status)>{{ $status->label() }}</option>
            @endforeach
        </select>
    </form>

    <div class="card overflow-hidden">
        @if ($revenues->isEmpty())
            <x-empty-state icon="receipt-percent" title="Belum ada pendapatan UMKM" description="Pendapatan dibuat otomatis saat pembayaran pesanan diverifikasi." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">UMKM</th>
                            <th class="table-th">Pesanan</th>
                            <th class="table-th text-right">Kotor</th>
                            <th class="table-th text-right">Biaya Platform</th>
                            <th class="table-th text-right">Bersih</th>
                            <th class="table-th">Status</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($revenues as $revenue)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td font-medium">{{ $revenue->umkmProfile->business_name }}</td>
                                <td class="table-td">{{ $revenue->order->order_number }}</td>
                                <td class="table-td text-right">{{ rupiah($revenue->gross_amount) }}</td>
                                <td class="table-td text-right text-red-500">-{{ rupiah($revenue->platform_fee) }}</td>
                                <td class="table-td text-right font-semibold">{{ rupiah($revenue->net_amount) }}</td>
                                <td class="table-td"><x-badge :color="$revenue->status->color()">{{ $revenue->status->label() }}</x-badge></td>
                                <td class="table-td text-right">
                                    @if ($revenue->status === \App\Enums\RevenueStatus::Pending)
                                        <form method="POST" action="{{ route('finance.revenues.settle', $revenue) }}" onsubmit="return confirm('Tandai pendapatan ini sudah dicairkan ke UMKM?')">
                                            @csrf
                                            <button type="submit" class="btn-primary !px-3 !py-1.5">Cairkan</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-zinc-400">{{ $revenue->settled_at?->translatedFormat('d M Y') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $revenues->links() }}</div>
        @endif
    </div>
</x-layouts.app>

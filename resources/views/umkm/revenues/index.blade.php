<x-layouts.app title="Pendapatan">
    <div class="mb-6 grid gap-4 sm:grid-cols-2">
        <x-stat-card title="Belum Dicairkan" :value="rupiah($pendingTotal)" icon="clock" color="amber" />
        <x-stat-card title="Sudah Dicairkan" :value="rupiah($settledTotal)" icon="check-badge" color="sky" />
    </div>

    <div class="card overflow-hidden">
        @if ($revenues->isEmpty())
            <x-empty-state icon="banknotes" title="Belum ada pendapatan" description="Pendapatan dari penjualan terverifikasi akan tercatat otomatis di sini." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">No. Pesanan</th>
                            <th class="table-th">Tanggal</th>
                            <th class="table-th text-right">Penjualan Kotor</th>
                            <th class="table-th text-right">Biaya Platform</th>
                            <th class="table-th text-right">Pendapatan Bersih</th>
                            <th class="table-th">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($revenues as $revenue)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td font-medium">{{ $revenue->order->order_number }}</td>
                                <td class="table-td">{{ $revenue->created_at->translatedFormat('d M Y') }}</td>
                                <td class="table-td text-right">{{ rupiah($revenue->gross_amount) }}</td>
                                <td class="table-td text-right text-red-500">-{{ rupiah($revenue->platform_fee) }}</td>
                                <td class="table-td text-right font-semibold">{{ rupiah($revenue->net_amount) }}</td>
                                <td class="table-td"><x-badge :color="$revenue->status->color()">{{ $revenue->status->label() }}</x-badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $revenues->links() }}</div>
        @endif
    </div>
</x-layouts.app>

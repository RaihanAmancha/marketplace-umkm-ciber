<x-layouts.app title="Verifikasi Pembayaran">
    <form method="GET" action="{{ route('finance.payments.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="relative min-w-56 flex-1 sm:max-w-sm">
            <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-zinc-400" />
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari no. pembayaran/pesanan/pelanggan..." class="form-input pl-9">
        </div>
        <select name="status" onchange="this.form.submit()" class="form-input !w-auto">
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected($activeStatus === $status)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-secondary">Cari</button>
    </form>

    <div class="card overflow-hidden">
        @if ($payments->isEmpty())
            <x-empty-state icon="banknotes" title="Tidak ada pembayaran" description="Pembayaran dengan status ini tidak ditemukan." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">No. Pembayaran</th>
                            <th class="table-th">Pesanan</th>
                            <th class="table-th">Pelanggan</th>
                            <th class="table-th">Metode</th>
                            <th class="table-th text-right">Nominal</th>
                            <th class="table-th">Status</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($payments as $payment)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td font-medium">{{ $payment->payment_number }}</td>
                                <td class="table-td">{{ $payment->order->order_number }}</td>
                                <td class="table-td">{{ $payment->user->name }}</td>
                                <td class="table-td">{{ $payment->method->label() }}</td>
                                <td class="table-td text-right font-semibold">{{ rupiah($payment->amount) }}</td>
                                <td class="table-td"><x-badge :color="$payment->status->color()">{{ $payment->status->label() }}</x-badge></td>
                                <td class="table-td text-right">
                                    <a href="{{ route('finance.payments.show', $payment) }}" class="btn-primary !px-3 !py-1.5">Periksa</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $payments->links() }}</div>
        @endif
    </div>
</x-layouts.app>

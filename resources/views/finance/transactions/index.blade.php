<x-layouts.app title="Transaksi Keuangan">
    <div class="mb-6 grid gap-4 sm:grid-cols-2">
        <x-stat-card title="Total Pemasukan (periode)" :value="rupiah($totalIncome)" icon="arrow-down-tray" color="sky" />
        <x-stat-card title="Total Pengeluaran (periode)" :value="rupiah($totalExpense)" icon="arrow-up-tray" color="red" />
    </div>

    <form method="GET" action="{{ route('finance.transactions.index') }}" class="mb-4 flex flex-wrap items-end gap-2">
        <div>
            <label class="form-label" for="dari">Dari</label>
            <input type="date" id="dari" name="dari" value="{{ $from }}" class="form-input !w-auto">
        </div>
        <div>
            <label class="form-label" for="sampai">Sampai</label>
            <input type="date" id="sampai" name="sampai" value="{{ $until }}" class="form-input !w-auto">
        </div>
        <select name="type" class="form-input !w-auto">
            <option value="">Semua Jenis</option>
            @foreach ($types as $type)
                <option value="{{ $type->value }}" @selected($activeType === $type)>{{ $type->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-secondary">Terapkan</button>
    </form>

    <div class="card overflow-hidden">
        @if ($transactions->isEmpty())
            <x-empty-state icon="wallet" title="Belum ada transaksi" description="Transaksi dibuat otomatis oleh sistem saat pembayaran diverifikasi." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">No. Transaksi</th>
                            <th class="table-th">Tanggal</th>
                            <th class="table-th">Jenis</th>
                            <th class="table-th">Deskripsi</th>
                            <th class="table-th text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($transactions as $transaction)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td font-medium">{{ $transaction->transaction_number }}</td>
                                <td class="table-td">{{ $transaction->transaction_date->translatedFormat('d M Y') }}</td>
                                <td class="table-td"><x-badge :color="$transaction->type->color()">{{ $transaction->type->label() }}</x-badge></td>
                                <td class="table-td max-w-sm"><p class="line-clamp-1">{{ $transaction->description }}</p></td>
                                <td class="table-td text-right font-semibold {{ $transaction->type === \App\Enums\TransactionType::Income ? 'text-sky-600 dark:text-sky-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $transaction->type === \App\Enums\TransactionType::Income ? '+' : '-' }}{{ rupiah($transaction->amount) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $transactions->links() }}</div>
        @endif
    </div>
</x-layouts.app>

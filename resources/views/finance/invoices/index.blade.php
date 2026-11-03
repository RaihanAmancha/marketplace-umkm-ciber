<x-layouts.app title="Invoice">
    <form method="GET" action="{{ route('finance.invoices.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="relative min-w-56 flex-1 sm:max-w-sm">
            <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-zinc-400" />
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari no. invoice/pesanan..." class="form-input pl-9">
        </div>
        <select name="status" onchange="this.form.submit()" class="form-input !w-auto">
            <option value="">Semua Status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected($activeStatus === $status)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-secondary">Cari</button>
    </form>

    <div class="card overflow-hidden">
        @if ($invoices->isEmpty())
            <x-empty-state icon="document-text" title="Tidak ada invoice" description="Invoice dibuat otomatis oleh sistem saat checkout." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">No. Invoice</th>
                            <th class="table-th">Pesanan</th>
                            <th class="table-th">Pelanggan</th>
                            <th class="table-th">Jatuh Tempo</th>
                            <th class="table-th text-right">Nominal</th>
                            <th class="table-th">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($invoices as $invoice)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td font-medium">{{ $invoice->invoice_number }}</td>
                                <td class="table-td">{{ $invoice->order->order_number }}</td>
                                <td class="table-td">{{ $invoice->order->user->name }}</td>
                                <td class="table-td">{{ $invoice->due_at->translatedFormat('d M Y H:i') }}</td>
                                <td class="table-td text-right font-semibold">{{ rupiah($invoice->amount) }}</td>
                                <td class="table-td"><x-badge :color="$invoice->status->color()">{{ $invoice->status->label() }}</x-badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $invoices->links() }}</div>
        @endif
    </div>
</x-layouts.app>

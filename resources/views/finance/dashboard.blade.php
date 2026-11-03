<x-layouts.app title="Dashboard Keuangan">
    {{-- Income hero --}}
    <section class="relative mb-6 overflow-hidden rounded-3xl bg-gradient-to-br from-sky-500 via-blue-600 to-indigo-700 p-6 shadow-xl shadow-sky-500/25 sm:p-8">
        <div class="pointer-events-none absolute -top-16 -right-10 h-48 w-48 animate-[float_8s_ease-in-out_infinite] rounded-full bg-white/10 blur-2xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/4 h-64 w-64 animate-[float_11s_ease-in-out_1s_infinite] rounded-full bg-sky-300/20 blur-3xl"></div>

        <div class="relative flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="flex items-center gap-2 text-sm font-medium text-sky-100">
                    <x-icon name="wallet" class="h-4 w-4" /> Total Pemasukan Keseluruhan
                </p>
                <p x-data="countUp" class="mt-2 text-4xl font-bold tracking-tight text-white">{{ rupiah($incomeTotal) }}</p>
                <p class="mt-1 text-sm text-sky-100/90">Seluruh transaksi tercatat otomatis oleh sistem — Anda hanya memverifikasi.</p>
            </div>
            <div class="flex gap-6 text-right">
                <div>
                    <p class="text-xs font-medium text-sky-100/80">Hari Ini</p>
                    <p x-data="countUp" class="mt-1 text-xl font-bold text-white">{{ rupiah($incomeToday) }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-sky-100/80">Bulan Ini</p>
                    <p x-data="countUp" class="mt-1 text-xl font-bold text-white">{{ rupiah($incomeThisMonth) }}</p>
                </div>
            </div>
        </div>
    </section>

    <div class="grid gap-4 sm:grid-cols-2" data-stagger>
        <x-stat-card title="Pembayaran Menunggu Verifikasi" :value="$paymentsWaiting" icon="banknotes" color="amber" :href="route('finance.payments.index')" />
        <x-stat-card title="Pendapatan UMKM Belum Cair" :value="rupiah($revenuePendingTotal)" icon="receipt-percent" color="violet" :href="route('finance.revenues.index')" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Chart --}}
        <div class="card p-5 xl:col-span-2" data-reveal>
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-zinc-900 dark:text-white">Pemasukan 30 Hari Terakhir</h2>
                <a href="{{ route('reports.financial') }}" class="text-sm font-semibold text-sky-600 transition hover:text-blue-700 dark:text-sky-400">Laporan lengkap</a>
            </div>
            @php $maxIncome = max(1, (float) $dailyIncome->max('total')); @endphp
            @if ($dailyIncome->isEmpty())
                <x-empty-state icon="chart-bar" title="Belum ada data pemasukan" />
            @else
                <div class="mt-6 flex h-44 items-end gap-1">
                    @foreach ($dailyIncome as $day)
                        <div class="group relative flex-1">
                            <div
                                class="w-full origin-bottom rounded-t-md bg-gradient-to-t from-sky-500 to-sky-300 transition-all duration-200 group-hover:from-blue-600 group-hover:to-sky-400 group-hover:shadow-lg group-hover:shadow-sky-300"
                                style="height: {{ max(6, (float) $day->total / $maxIncome * 160) }}px; animation: grow-bar 0.9s cubic-bezier(0.22, 1, 0.36, 1) {{ 0.03 * $loop->index }}s both;"
                            ></div>
                            <div class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-2 -translate-x-1/2 scale-90 rounded-lg bg-sky-950 px-2.5 py-1.5 text-[10px] font-semibold whitespace-nowrap text-white opacity-0 shadow-xl transition-all duration-200 group-hover:scale-100 group-hover:opacity-100">
                                {{ \Illuminate\Support\Carbon::parse($day->date)->translatedFormat('d M') }} · {{ rupiah($day->total) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Verification queue --}}
        <div class="card p-5" data-reveal>
            <div class="flex items-center justify-between">
                <h2 class="flex items-center gap-2 text-base font-bold text-zinc-900 dark:text-white">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-60"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                    </span>
                    Antrean Verifikasi
                </h2>
                <a href="{{ route('finance.payments.index') }}" class="text-sm font-semibold text-sky-600 transition hover:text-blue-700 dark:text-sky-400">Semua</a>
            </div>
            @if ($recentPayments->isEmpty())
                <x-empty-state icon="check-badge" title="Tidak ada antrean" description="Semua pembayaran sudah diverifikasi." />
            @else
                <ul class="mt-4 space-y-1" data-stagger>
                    @foreach ($recentPayments as $payment)
                        <li>
                            <a href="{{ route('finance.payments.show', $payment) }}" class="group flex items-center justify-between gap-3 rounded-xl px-2 py-2.5 transition-colors hover:bg-sky-50/70 dark:hover:bg-zinc-800/70">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-zinc-900 group-hover:text-sky-700 dark:text-white">{{ $payment->order->order_number }}</p>
                                    <p class="truncate text-xs text-zinc-400">{{ $payment->user->name }} · {{ $payment->proof_uploaded_at?->diffForHumans() }}</p>
                                </div>
                                <span class="shrink-0 text-sm font-bold text-zinc-900 dark:text-white">{{ rupiah($payment->amount) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- Recent transactions --}}
    <div class="card mt-6 p-5" data-reveal>
        <div class="flex items-center justify-between">
            <h2 class="flex items-center gap-2 text-base font-bold text-zinc-900 dark:text-white">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-sky-100 text-sky-600 dark:bg-sky-950 dark:text-sky-400"><x-icon name="arrow-path" class="h-4 w-4" /></span>
                Transaksi Terbaru
            </h2>
            <a href="{{ route('finance.transactions.index') }}" class="text-sm font-semibold text-sky-600 transition hover:text-blue-700 dark:text-sky-400">Lihat semua</a>
        </div>
        @if (($recentTransactions ?? collect())->isEmpty())
            <x-empty-state icon="wallet" title="Belum ada transaksi" description="Transaksi dibuat otomatis saat pembayaran diverifikasi." />
        @else
            <ul class="mt-4 divide-y divide-sky-50 dark:divide-zinc-800">
                @foreach ($recentTransactions as $transaction)
                    <li class="flex items-center gap-4 py-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl {{ $transaction->type === \App\Enums\TransactionType::Income ? 'bg-gradient-to-br from-sky-400 to-blue-500 shadow-sky-500/25' : 'bg-gradient-to-br from-red-400 to-rose-500 shadow-red-500/25' }} text-white shadow-lg">
                            <x-icon :name="$transaction->type === \App\Enums\TransactionType::Income ? 'arrow-down-tray' : 'arrow-up-tray'" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-zinc-900 dark:text-white">{{ $transaction->description }}</p>
                            <p class="text-xs text-zinc-400">{{ $transaction->transaction_number }} · {{ $transaction->transaction_date->translatedFormat('d M Y') }}</p>
                        </div>
                        <p class="shrink-0 text-sm font-bold {{ $transaction->type === \App\Enums\TransactionType::Income ? 'text-sky-600 dark:text-sky-400' : 'text-red-600 dark:text-red-400' }}">
                            {{ $transaction->type === \App\Enums\TransactionType::Income ? '+' : '-' }}{{ rupiah($transaction->amount) }}
                        </p>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-layouts.app>

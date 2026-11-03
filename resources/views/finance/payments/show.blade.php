<x-layouts.app :title="'Pembayaran '.$payment->payment_number">
    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('finance.payments.index') }}" class="inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-sky-600 dark:text-zinc-400">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar pembayaran
        </a>

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Proof --}}
            <div class="card p-6">
                <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Bukti Pembayaran</h2>
                @if ($payment->proof_path)
                    @php $isPdf = str_ends_with(strtolower($payment->proof_path), '.pdf'); @endphp
                    <div class="mt-4">
                        @if ($isPdf)
                            <a href="{{ $payment->proofUrl() }}" target="_blank" class="btn-secondary w-full">
                                <x-icon name="document-text" class="h-4 w-4" /> Buka Bukti (PDF)
                            </a>
                        @else
                            <a href="{{ $payment->proofUrl() }}" target="_blank">
                                <img src="{{ $payment->proofUrl() }}" alt="Bukti pembayaran" class="w-full rounded-lg border border-zinc-200 dark:border-zinc-700">
                            </a>
                        @endif
                        <p class="mt-2 text-xs text-zinc-400">Diunggah {{ $payment->proof_uploaded_at?->translatedFormat('d F Y H:i') }}</p>
                    </div>
                @else
                    <x-empty-state icon="photo" title="Belum ada bukti" description="Pelanggan belum mengunggah bukti pembayaran." />
                @endif

                @can('verify', $payment)
                    <div class="mt-4 flex gap-2 border-t border-zinc-100 pt-4 dark:border-zinc-800">
                        <form method="POST" action="{{ route('finance.payments.verify', $payment) }}" class="flex-1" onsubmit="return confirm('Verifikasi pembayaran ini? Sistem akan otomatis membuat transaksi, kwitansi, pendapatan UMKM, dan mengeluarkan stok.')">
                            @csrf
                            <button type="submit" class="btn-primary w-full">
                                <x-icon name="check-badge" class="h-4 w-4" /> Verifikasi Pembayaran
                            </button>
                        </form>
                        <button type="button" @click="$dispatch('open-modal', 'reject-payment')" class="btn-danger flex-1">
                            <x-icon name="x-mark" class="h-4 w-4" /> Tolak
                        </button>
                    </div>
                @endcan
            </div>

            {{-- Details --}}
            <div class="space-y-4">
                <div class="card p-6">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Detail Pembayaran</h2>
                        <x-badge :color="$payment->status->color()">{{ $payment->status->label() }}</x-badge>
                    </div>
                    <dl class="mt-4 space-y-2.5 text-sm">
                        <div class="flex justify-between"><dt class="text-zinc-400">No. Pembayaran</dt><dd class="font-medium text-zinc-900 dark:text-white">{{ $payment->payment_number }}</dd></div>
                        <div class="flex justify-between"><dt class="text-zinc-400">No. Invoice</dt><dd class="font-medium text-zinc-900 dark:text-white">{{ $payment->invoice->invoice_number }}</dd></div>
                        <div class="flex justify-between"><dt class="text-zinc-400">No. Pesanan</dt><dd class="font-medium text-zinc-900 dark:text-white">{{ $payment->order->order_number }}</dd></div>
                        <div class="flex justify-between"><dt class="text-zinc-400">Pelanggan</dt><dd class="font-medium text-zinc-900 dark:text-white">{{ $payment->user->name }}</dd></div>
                        <div class="flex justify-between"><dt class="text-zinc-400">Metode</dt><dd class="font-medium text-zinc-900 dark:text-white">{{ $payment->method->label() }}</dd></div>
                        <div class="flex justify-between border-t border-zinc-100 pt-2.5 dark:border-zinc-800">
                            <dt class="font-semibold text-zinc-900 dark:text-white">Nominal</dt>
                            <dd class="text-lg font-bold text-sky-600 dark:text-sky-400">{{ rupiah($payment->amount) }}</dd>
                        </div>
                        @if ($payment->verifier)
                            <div class="flex justify-between"><dt class="text-zinc-400">Diproses oleh</dt><dd class="text-zinc-700 dark:text-zinc-300">{{ $payment->verifier->name }} · {{ $payment->verified_at?->translatedFormat('d M Y H:i') }}</dd></div>
                        @endif
                        @if ($payment->rejection_reason)
                            <div><dt class="text-zinc-400">Alasan Penolakan</dt><dd class="mt-0.5 text-red-600 dark:text-red-400">{{ $payment->rejection_reason }}</dd></div>
                        @endif
                    </dl>
                </div>

                <div class="card p-6">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Item Pesanan</h2>
                    <ul class="mt-3 divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($payment->order->items as $item)
                            <li class="flex justify-between gap-3 py-2 text-sm">
                                <span class="min-w-0">
                                    <span class="line-clamp-1 text-zinc-800 dark:text-zinc-200">{{ $item->product_name }}</span>
                                    <span class="text-xs text-zinc-400">{{ $item->quantity }} × {{ rupiah($item->price) }}</span>
                                </span>
                                <span class="shrink-0 font-medium text-zinc-900 dark:text-white">{{ rupiah($item->subtotal) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="reject-payment" title="Tolak Pembayaran">
        <form method="POST" action="{{ route('finance.payments.reject', $payment) }}" class="space-y-4">
            @csrf
            <p class="text-sm text-zinc-600 dark:text-zinc-300">Pelanggan akan diminta mengunggah ulang bukti pembayaran yang valid.</p>
            <x-textarea label="Alasan Penolakan" name="reason" rows="3" required placeholder="Contoh: nominal transfer tidak sesuai" />
            <div class="flex justify-end gap-2">
                <button type="button" @click="$dispatch('close-modal', 'reject-payment')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-danger">Tolak Pembayaran</button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>

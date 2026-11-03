<x-layouts.shop :title="'Pesanan '.$order->order_number">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('orders.index') }}" class="mb-1 inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-sky-600 dark:text-zinc-400">
                <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar pesanan
            </a>
            <h1 class="text-xl font-bold text-zinc-900 dark:text-white">{{ $order->order_number }}</h1>
            <p class="text-sm text-zinc-400">Dibuat {{ $order->created_at->translatedFormat('d F Y H:i') }}</p>
        </div>
        <x-badge :color="$order->status->color()" class="!px-3 !py-1 !text-sm">{{ $order->status->label() }}</x-badge>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            {{-- Payment section --}}
            @if ($order->status === \App\Enums\OrderStatus::PendingPayment && $payment !== null)
                <div class="card border-sky-300 p-5 dark:border-sky-800">
                    <h2 class="flex items-center gap-2 text-base font-semibold text-zinc-900 dark:text-white">
                        <x-icon name="qr-code" class="h-5 w-5 text-sky-600" />
                        Pembayaran QRIS
                    </h2>

                    @if ($order->invoice)
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                            Selesaikan pembayaran sebelum
                            <span class="font-semibold text-zinc-800 dark:text-zinc-200">{{ $order->invoice->due_at->translatedFormat('d F Y H:i') }}</span>.
                        </p>
                    @endif

                    <div class="mt-4 grid gap-6 sm:grid-cols-2">
                        <div class="flex flex-col items-center rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                            @php $qrisImage = data_get($payment->gateway_payload, 'qris_image') ?? \App\Models\Setting::get('payment.qris_image'); @endphp
                            @if ($qrisImage)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($qrisImage) }}" alt="Kode QRIS" class="w-full max-w-56 rounded-lg">
                            @else
                                <div class="flex aspect-square w-full max-w-56 items-center justify-center rounded-lg bg-zinc-100 text-zinc-300 dark:bg-zinc-800 dark:text-zinc-600">
                                    <x-icon name="qr-code" class="h-20 w-20" />
                                </div>
                            @endif
                            <p class="mt-3 text-sm font-semibold text-zinc-900 dark:text-white">{{ \App\Models\Setting::get('payment.qris_merchant_name', 'CIBER Kota Depok') }}</p>
                            <p class="text-xs text-zinc-400">Scan dengan aplikasi pembayaran apa pun</p>
                        </div>

                        <div>
                            <div class="rounded-lg bg-zinc-50 p-4 text-center dark:bg-zinc-800">
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">Total yang harus dibayar</p>
                                <p class="mt-1 text-2xl font-bold text-sky-600 dark:text-sky-400">{{ rupiah($order->total) }}</p>
                            </div>

                            @if ($payment->rejection_reason)
                                <div class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 text-xs text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-300">
                                    Bukti sebelumnya ditolak: {{ $payment->rejection_reason }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('orders.payment-proof.store', $order) }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                                @csrf
                                <x-input label="Unggah Bukti Pembayaran" name="proof" type="file" accept=".jpg,.jpeg,.png,.pdf" required hint="Format: JPG, PNG, atau PDF. Maks 4MB." />
                                <button type="submit" class="btn-primary w-full">
                                    <x-icon name="arrow-up-tray" class="h-4 w-4" />
                                    Kirim Bukti Pembayaran
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @elseif ($order->status === \App\Enums\OrderStatus::WaitingVerification)
                <div class="card flex items-start gap-3 border-sky-300 p-5 dark:border-sky-800">
                    <x-icon name="clock" class="mt-0.5 h-6 w-6 shrink-0 text-sky-500" />
                    <div>
                        <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Bukti pembayaran sedang diverifikasi</h2>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                            Tim keuangan sedang memeriksa bukti pembayaran Anda. Anda akan mendapat notifikasi setelah verifikasi selesai.
                        </p>
                    </div>
                </div>
            @endif

            {{-- Items --}}
            <div class="card p-5">
                <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Rincian Produk</h2>
                <ul class="mt-4 divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($order->items as $item)
                        <li class="flex gap-4 py-3 first:pt-0 last:pb-0">
                            <div class="h-14 w-14 shrink-0 overflow-hidden rounded-lg bg-zinc-100 dark:bg-zinc-800">
                                @if ($item->product?->primaryImageUrl())
                                    <img src="{{ $item->product->primaryImageUrl() }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-zinc-300 dark:text-zinc-600">
                                        <x-icon name="photo" class="h-6 w-6" />
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="line-clamp-1 text-sm font-medium text-zinc-900 dark:text-white">{{ $item->product_name }}</p>
                                <p class="text-xs text-zinc-400">{{ $item->quantity }} × {{ rupiah($item->price) }}</p>
                            </div>
                            <p class="shrink-0 text-sm font-semibold text-zinc-900 dark:text-white">{{ rupiah($item->subtotal) }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">
            <div class="card p-5">
                <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Ringkasan</h2>
                <dl class="mt-3 space-y-2 text-sm">
                    <div class="flex justify-between text-zinc-500 dark:text-zinc-400">
                        <dt>Subtotal</dt>
                        <dd>{{ rupiah($order->subtotal) }}</dd>
                    </div>
                    <div class="flex justify-between text-zinc-500 dark:text-zinc-400">
                        <dt>Ongkos Kirim</dt>
                        <dd>{{ (float) $order->shipping_cost > 0 ? rupiah($order->shipping_cost) : 'Gratis' }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-zinc-100 pt-2 text-base font-bold text-zinc-900 dark:border-zinc-800 dark:text-white">
                        <dt>Total</dt>
                        <dd>{{ rupiah($order->total) }}</dd>
                    </div>
                </dl>

                @if ($order->invoice)
                    <a href="{{ route('orders.invoice', $order) }}" class="btn-secondary mt-4 w-full">
                        <x-icon name="document-arrow-down" class="h-4 w-4" />
                        Unduh Invoice
                    </a>
                @endif

                @if ($order->receipt)
                    <a href="{{ route('orders.receipt', $order) }}" class="btn-secondary mt-2 w-full">
                        <x-icon name="receipt-percent" class="h-4 w-4" />
                        Unduh Kwitansi
                    </a>
                @endif

                @can('cancel', $order)
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <button type="submit" class="btn-danger mt-2 w-full">Batalkan Pesanan</button>
                    </form>
                @endcan

                @can('complete', $order)
                    <form method="POST" action="{{ route('orders.complete', $order) }}">
                        @csrf
                        <button type="submit" class="btn-primary mt-2 w-full">
                            <x-icon name="check" class="h-4 w-4" />
                            Pesanan Diterima
                        </button>
                    </form>
                @endcan
            </div>

            <div class="card p-5">
                <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Pengambilan</h2>
                <dl class="mt-3 space-y-2 text-sm text-zinc-600 dark:text-zinc-300">
                    <div class="flex items-start gap-2">
                        <x-icon :name="$order->shipping_method === 'delivery' ? 'truck' : 'building-storefront'" class="mt-0.5 h-4 w-4 shrink-0 text-zinc-400" />
                        <span>{{ $order->shipping_method === 'delivery' ? 'Diantar' : 'Ambil di Distribution Center' }}</span>
                    </div>
                    <div class="flex items-start gap-2">
                        <x-icon name="user" class="mt-0.5 h-4 w-4 shrink-0 text-zinc-400" />
                        <span>{{ $order->recipient_name }} — {{ $order->recipient_phone }}</span>
                    </div>
                    @if ($order->shipping_address)
                        <div class="flex items-start gap-2">
                            <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-zinc-400" />
                            <span>{{ $order->shipping_address }}</span>
                        </div>
                    @endif
                    @if ($order->notes)
                        <div class="flex items-start gap-2">
                            <x-icon name="document-text" class="mt-0.5 h-4 w-4 shrink-0 text-zinc-400" />
                            <span>{{ $order->notes }}</span>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</x-layouts.shop>

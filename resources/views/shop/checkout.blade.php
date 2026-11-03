<x-layouts.shop title="Checkout">
    <h1 class="mb-6 text-xl font-bold text-zinc-900 dark:text-white">Checkout</h1>

    <form method="POST" action="{{ route('checkout.store') }}" x-data="{ method: '{{ old('shipping_method', 'pickup') }}' }">
        @csrf

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <div class="card p-5">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Metode Pengambilan</h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border p-4 transition" :class="method === 'pickup' ? 'border-sky-500 bg-sky-50/60 dark:bg-sky-950/30' : 'border-zinc-200 dark:border-zinc-700'">
                            <input type="radio" name="shipping_method" value="pickup" x-model="method" class="mt-0.5 h-4 w-4 border-zinc-300 text-sky-600 focus:ring-sky-500">
                            <span>
                                <span class="flex items-center gap-2 text-sm font-semibold text-zinc-900 dark:text-white">
                                    <x-icon name="building-storefront" class="h-4 w-4" /> Ambil di DC
                                </span>
                                <span class="mt-1 block text-xs text-zinc-500 dark:text-zinc-400">Ambil pesanan langsung di Distribution Center CIBER Depok. Gratis.</span>
                            </span>
                        </label>
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border p-4 transition" :class="method === 'delivery' ? 'border-sky-500 bg-sky-50/60 dark:bg-sky-950/30' : 'border-zinc-200 dark:border-zinc-700'">
                            <input type="radio" name="shipping_method" value="delivery" x-model="method" class="mt-0.5 h-4 w-4 border-zinc-300 text-sky-600 focus:ring-sky-500">
                            <span>
                                <span class="flex items-center gap-2 text-sm font-semibold text-zinc-900 dark:text-white">
                                    <x-icon name="truck" class="h-4 w-4" /> Diantar
                                </span>
                                <span class="mt-1 block text-xs text-zinc-500 dark:text-zinc-400">Pesanan diantar sesuai jadwal distribusi DC (area Depok).</span>
                            </span>
                        </label>
                    </div>
                </div>

                <div class="card p-5">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Data Penerima</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <x-input label="Nama Penerima" name="recipient_name" required :value="auth()->user()->name" />
                        <x-input label="Telepon Penerima" name="recipient_phone" type="tel" required :value="auth()->user()->phone" />
                        <div class="sm:col-span-2" x-show="method === 'delivery'" x-cloak>
                            <x-textarea label="Alamat Pengiriman" name="shipping_address" rows="3" placeholder="Alamat lengkap tujuan pengiriman" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-textarea label="Catatan (opsional)" name="notes" rows="2" placeholder="Catatan untuk pesanan Anda" />
                        </div>
                    </div>
                </div>

                <div class="card p-5">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Pembayaran</h2>
                    <div class="mt-4 flex items-center gap-3 rounded-lg border border-sky-200 bg-sky-50/60 p-4 dark:border-sky-900 dark:bg-sky-950/30">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-600 text-white">
                            <x-icon name="qr-code" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-zinc-900 dark:text-white">QRIS</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">Scan kode QRIS setelah pesanan dibuat, lalu unggah bukti pembayaran.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="card sticky top-20 p-5">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Ringkasan Pesanan</h2>
                    <ul class="mt-4 space-y-3">
                        @foreach ($cart->items as $item)
                            <li class="flex justify-between gap-3 text-sm">
                                <span class="min-w-0">
                                    <span class="line-clamp-1 text-zinc-800 dark:text-zinc-200">{{ $item->product->name }}</span>
                                    <span class="text-xs text-zinc-400">{{ $item->quantity }} × {{ rupiah($item->product->price) }}</span>
                                </span>
                                <span class="shrink-0 font-medium text-zinc-900 dark:text-white">{{ rupiah($item->subtotal()) }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <dl class="mt-4 space-y-2 border-t border-zinc-100 pt-4 text-sm dark:border-zinc-800">
                        <div class="flex justify-between text-zinc-500 dark:text-zinc-400">
                            <dt>Ongkos Kirim</dt>
                            <dd>Gratis</dd>
                        </div>
                        <div class="flex justify-between text-base font-bold text-zinc-900 dark:text-white">
                            <dt>Total</dt>
                            <dd>{{ rupiah($cart->subtotal()) }}</dd>
                        </div>
                    </dl>
                    <button type="submit" class="btn-primary mt-5 w-full py-2.5">Buat Pesanan</button>
                    <p class="mt-3 text-center text-xs text-zinc-400">Invoice dibuat otomatis dan berlaku {{ config('payment.invoice_ttl_hours') }} jam.</p>
                </div>
            </div>
        </div>
    </form>
</x-layouts.shop>

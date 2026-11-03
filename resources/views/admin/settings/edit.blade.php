<x-layouts.app title="Pengaturan">
    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PATCH')

            <div class="card p-6">
                <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Identitas Situs</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <x-input label="Nama Situs" name="site_name" required :value="$settings['site.name']->value ?? 'CIBER Distribution Center'" />
                    <x-input label="Tagline" name="site_tagline" :value="$settings['site.tagline']->value ?? ''" />
                    <div class="sm:col-span-2">
                        <x-input label="Alamat" name="site_address" :value="$settings['site.address']->value ?? ''" />
                    </div>
                    <x-input label="Telepon" name="site_phone" :value="$settings['site.phone']->value ?? ''" />
                    <x-input label="Email" name="site_email" type="email" :value="$settings['site.email']->value ?? ''" />
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Pembayaran QRIS</h2>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                    Unggah gambar QRIS statis milik koperasi/CIBER. Gambar ini ditampilkan kepada pelanggan saat pembayaran.
                </p>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <x-input label="Nama Merchant QRIS" name="qris_merchant_name" required :value="$settings['payment.qris_merchant_name']->value ?? 'CIBER Kota Depok'" />
                    <x-input label="Gambar QRIS" name="qris_image" type="file" accept=".jpg,.jpeg,.png" hint="JPG/PNG maks 2MB." />

                    @if (($settings['payment.qris_image']->value ?? null) !== null)
                        <div class="sm:col-span-2">
                            <p class="form-label">QRIS Saat Ini</p>
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings['payment.qris_image']->value) }}" alt="QRIS" class="w-48 rounded-lg border border-zinc-200 dark:border-zinc-700">
                        </div>
                    @endif

                    <x-input label="Biaya Platform (%)" name="platform_fee_percent" type="number" min="0" max="100" step="0.5" required :value="$settings['payment.platform_fee_percent']->value ?? '5'" hint="Persentase potongan dari pendapatan UMKM per pesanan." />
                    <x-input label="Masa Berlaku Invoice (jam)" name="invoice_ttl_hours" type="number" min="1" max="168" required :value="$settings['payment.invoice_ttl_hours']->value ?? '24'" />
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</x-layouts.app>

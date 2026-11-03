<x-layouts.shop title="Beranda">
    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-sky-500 via-sky-600 to-blue-700 shadow-2xl shadow-sky-500/30">
        <div class="pointer-events-none absolute -top-20 -right-16 h-72 w-72 animate-[float_9s_ease-in-out_infinite] rounded-full bg-white/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/4 h-80 w-80 animate-[float_12s_ease-in-out_1.5s_infinite] rounded-full bg-blue-300/20 blur-3xl"></div>
        <div class="pointer-events-none absolute top-10 right-1/3 h-24 w-24 animate-[float_7s_ease-in-out_0.5s_infinite] rounded-full bg-sky-300/25 blur-xl"></div>

        <div class="relative grid items-center gap-8 p-8 sm:p-12 lg:grid-cols-2">
            <div data-stagger>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-3.5 py-1.5 text-xs font-semibold text-sky-50 backdrop-blur-sm">
                    <x-icon name="sparkles" class="h-3.5 w-3.5" />
                    Marketplace Resmi UMKM Kota Depok
                </span>
                <h1 class="mt-4 text-3xl leading-tight font-bold text-white sm:text-5xl">
                    Belanja Produk UMKM,<br>
                    <span class="bg-gradient-to-r from-sky-200 to-white bg-clip-text text-transparent">Langsung dari Distribution Center</span>
                </h1>
                <p class="mt-4 max-w-lg text-sky-50/90 sm:text-lg">
                    Semua produk terverifikasi dan tersedia di DC CIBER Kota Depok —
                    kualitas terjamin, stok akurat, pembayaran mudah dengan QRIS.
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('shop.catalog') }}" class="btn bg-white !px-6 !py-3 text-sky-700 shadow-xl shadow-sky-900/20 hover:-translate-y-0.5 hover:bg-sky-50 hover:shadow-2xl focus:ring-white">
                        Jelajahi Katalog
                        <x-icon name="chevron-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('register.umkm') }}" class="btn border border-white/40 !px-6 !py-3 text-white backdrop-blur-sm hover:-translate-y-0.5 hover:bg-white/10 focus:ring-white">
                        Gabung sebagai UMKM
                    </a>
                </div>

                {{-- Trust strip --}}
                <div class="mt-8 flex flex-wrap gap-6">
                    @foreach ([
                        ['icon' => 'check-badge', 'label' => 'Produk Terverifikasi'],
                        ['icon' => 'qr-code', 'label' => 'Pembayaran QRIS'],
                        ['icon' => 'truck', 'label' => 'Distribusi Terjadwal'],
                    ] as $item)
                        <div class="flex items-center gap-2 text-sm font-medium text-sky-50/90">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-white/15 backdrop-blur-sm">
                                <x-icon :name="$item['icon']" class="h-4 w-4" />
                            </span>
                            {{ $item['label'] }}
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="relative hidden justify-center lg:flex">
                <div class="animate-float relative">
                    <div class="absolute inset-0 -m-8 rounded-full bg-white/10 blur-2xl"></div>
                    <x-icon name="building-storefront" class="relative h-64 w-64 text-white/20" />
                    <span class="absolute top-6 -left-8 flex h-14 w-14 animate-[float_6s_ease-in-out_0.8s_infinite] items-center justify-center rounded-2xl bg-white/95 text-sky-600 shadow-2xl">
                        <x-icon name="qr-code" class="h-7 w-7" />
                    </span>
                    <span class="absolute -right-6 bottom-10 flex h-14 w-14 animate-[float_7s_ease-in-out_1.4s_infinite] items-center justify-center rounded-2xl bg-white/95 text-blue-600 shadow-2xl">
                        <x-icon name="shopping-bag" class="h-7 w-7" />
                    </span>
                    <span class="absolute -top-4 right-6 flex h-11 w-11 animate-[float_5s_ease-in-out_2s_infinite] items-center justify-center rounded-xl bg-white/95 text-sky-500 shadow-2xl">
                        <x-icon name="heart" class="h-5 w-5" />
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="mt-12" data-reveal>
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Jelajahi Kategori</h2>
                <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">Temukan produk sesuai kebutuhan Anda</p>
            </div>
            <a href="{{ route('shop.catalog') }}" class="btn-secondary !px-3 !py-1.5 text-xs">Lihat semua</a>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6" data-stagger>
            @foreach ($categories as $category)
                <a href="{{ route('shop.catalog', ['kategori' => $category->slug]) }}" class="card card-hover group flex flex-col items-center gap-2.5 p-5 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-100 to-blue-100 text-sky-600 transition-all duration-300 group-hover:from-sky-500 group-hover:to-blue-600 group-hover:text-white group-hover:shadow-lg group-hover:shadow-sky-500/30 group-hover:scale-110 dark:from-zinc-800 dark:to-zinc-800 dark:text-sky-400">
                        <x-icon :name="$category->icon ?? 'squares-2x2'" class="h-6 w-6" />
                    </span>
                    <span class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">{{ $category->name }}</span>
                    <span class="rounded-full bg-sky-50 px-2 py-0.5 text-xs font-medium text-sky-500 dark:bg-zinc-800 dark:text-sky-400">{{ $category->products_count }} produk</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured --}}
    @if ($featuredProducts->isNotEmpty())
        <section class="mt-12" data-reveal>
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="flex items-center gap-2 text-xl font-bold text-zinc-900 dark:text-white">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow-lg shadow-amber-400/30">
                            <x-icon name="star" class="h-4 w-4" />
                        </span>
                        Produk Unggulan
                    </h2>
                    <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">Pilihan terbaik dari UMKM Kota Depok</p>
                </div>
                <a href="{{ route('shop.catalog') }}" class="btn-secondary !px-3 !py-1.5 text-xs">Lihat semua</a>
            </div>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4" data-stagger>
                @foreach ($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Latest --}}
    <section class="mt-12" data-reveal>
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Produk Terbaru</h2>
                <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">Baru tiba di Distribution Center</p>
            </div>
            <a href="{{ route('shop.catalog') }}" class="btn-secondary !px-3 !py-1.5 text-xs">Lihat semua</a>
        </div>
        @if ($latestProducts->isEmpty())
            <div class="card">
                <x-empty-state icon="cube" title="Belum ada produk" description="Produk UMKM akan tampil di sini setelah dipublikasikan." />
            </div>
        @else
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4" data-stagger>
                @foreach ($latestProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- CTA banner --}}
    <section class="relative mt-14 overflow-hidden rounded-3xl border border-sky-100 bg-gradient-to-r from-sky-50 via-white to-blue-50 p-8 text-center shadow-lg shadow-sky-100/60 sm:p-12 dark:border-zinc-800 dark:from-zinc-900 dark:via-zinc-900 dark:to-zinc-900 dark:shadow-none" data-reveal>
        <div class="pointer-events-none absolute -top-12 left-10 h-40 w-40 rounded-full bg-sky-200/40 blur-3xl dark:bg-sky-900/20"></div>
        <div class="pointer-events-none absolute -right-8 -bottom-16 h-48 w-48 rounded-full bg-blue-200/40 blur-3xl dark:bg-blue-900/20"></div>

        <div class="relative">
            <span class="mx-auto flex h-14 w-14 animate-float items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-blue-600 text-white shadow-xl shadow-sky-500/40">
                <x-icon name="building-storefront" class="h-7 w-7" />
            </span>
            <h2 class="mt-5 text-2xl font-bold text-zinc-900 dark:text-white">Punya Usaha UMKM di Depok?</h2>
            <p class="mx-auto mt-2 max-w-xl text-zinc-500 dark:text-zinc-400">
                Titipkan produk Anda di Distribution Center CIBER — kami bantu verifikasi, penyimpanan, penjualan, hingga pencatatan keuangan otomatis.
            </p>
            <a href="{{ route('register.umkm') }}" class="btn-primary mt-6 !px-8 !py-3">
                Daftar Sekarang, Gratis
                <x-icon name="chevron-right" class="h-4 w-4" />
            </a>
        </div>
    </section>
</x-layouts.shop>

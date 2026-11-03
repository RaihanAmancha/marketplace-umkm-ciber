@props(['title' => ''])

@php
    $cartCount = 0;

    if (auth()->check()) {
        $cartCount = (int) \App\Models\CartItem::query()
            ->whereHas('cart', fn ($query) => $query->where('user_id', auth()->id()))
            ->sum('quantity');
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body x-data="{ scrolled: false }" @scroll.window.passive="scrolled = window.scrollY > 400">
    <div id="nav-progress"></div>

    <div class="flex min-h-screen flex-col">
        <header class="glass sticky top-0 z-30 border-b !border-sky-100/80 dark:!border-zinc-800">
            <div class="mx-auto flex h-16 max-w-7xl items-center gap-4 px-4 sm:px-6">
                <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-2.5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-blue-600 text-white shadow-lg shadow-sky-500/40 transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3">
                        <x-icon name="building-storefront" class="h-5 w-5" />
                    </span>
                    <span class="hidden text-base font-bold text-zinc-900 sm:block dark:text-white">CIBER<span class="text-sky-500"> DC</span></span>
                </a>

                <form action="{{ route('shop.catalog') }}" method="GET" class="hidden max-w-md flex-1 md:block">
                    <div class="relative">
                        <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-sky-400" />
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk UMKM..." class="form-input pl-9">
                    </div>
                </form>

                <nav class="ml-auto flex items-center gap-1">
                    <a href="{{ route('shop.catalog') }}" class="hidden rounded-xl px-3 py-2 text-sm font-semibold text-zinc-600 transition-all duration-200 hover:bg-sky-100/70 hover:text-sky-700 sm:block dark:text-zinc-300 dark:hover:bg-zinc-800 dark:hover:text-sky-300">Katalog</a>

                    <button type="button" @click="$store.theme.toggle()" class="icon-btn" aria-label="Ganti tema">
                        <span x-show="!$store.theme.dark" class="inline-flex"><x-icon name="moon" class="h-5 w-5" /></span>
                        <span x-show="$store.theme.dark" x-cloak class="inline-flex"><x-icon name="sun" class="h-5 w-5" /></span>
                    </button>

                    @auth
                        <a href="{{ route('wishlist.index') }}" class="icon-btn group/wl" aria-label="Wishlist">
                            <x-icon name="heart" class="h-5 w-5 transition-transform duration-200 group-hover/wl:scale-110" />
                        </a>

                        <a href="{{ route('cart.index') }}" class="icon-btn relative group/cart" aria-label="Keranjang">
                            <x-icon name="shopping-cart" class="h-5 w-5 transition-transform duration-200 group-hover/cart:scale-110" />
                            @if ($cartCount > 0)
                                <span class="absolute -top-0.5 -right-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-gradient-to-br from-sky-500 to-blue-600 px-1 text-[10px] font-bold text-white shadow">{{ $cartCount > 9 ? '9+' : $cartCount }}</span>
                            @endif
                        </a>

                        <x-notification-bell />

                        <div x-data="{ open: false }" class="relative">
                            <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-xl px-2 py-1.5 transition-all duration-200 hover:bg-sky-100/70 dark:hover:bg-zinc-800">
                                <span class="flex h-8 w-8 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-sky-400 to-blue-600 text-sm font-bold text-white shadow-md shadow-sky-500/30 ring-2 ring-white dark:ring-zinc-800">
                                    @if (auth()->user()->avatar_path)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url(auth()->user()->avatar_path) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover">
                                    @else
                                        {{ str(auth()->user()->name)->substr(0, 1)->upper() }}
                                    @endif
                                </span>
                                <x-icon name="chevron-down" class="hidden h-4 w-4 text-zinc-400 transition-transform duration-200 sm:block" x-bind:class="open && 'rotate-180'" />
                            </button>

                            <div
                                x-show="open" x-cloak @click.outside="open = false"
                                x-transition:enter="transition ease-[cubic-bezier(0.34,1.56,0.64,1)] duration-250"
                                x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="glass absolute right-0 z-40 mt-2 w-56 origin-top-right overflow-hidden rounded-2xl py-1 shadow-2xl shadow-sky-900/10"
                            >
                                <div class="border-b border-sky-100/80 bg-gradient-to-r from-sky-50/80 to-blue-50/40 px-4 py-3 dark:border-zinc-800 dark:from-zinc-900 dark:to-zinc-900">
                                    <p class="truncate text-sm font-bold text-zinc-900 dark:text-white">{{ auth()->user()->name }}</p>
                                    <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ auth()->user()->email }}</p>
                                </div>
                                @if (! auth()->user()->isCustomer())
                                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-zinc-700 transition-colors hover:bg-sky-50 hover:text-sky-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
                                        <x-icon name="squares-2x2" class="h-4 w-4" /> Dashboard
                                    </a>
                                @endif
                                <a href="{{ route('orders.index') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-zinc-700 transition-colors hover:bg-sky-50 hover:text-sky-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
                                    <x-icon name="shopping-bag" class="h-4 w-4" /> Pesanan Saya
                                </a>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-zinc-700 transition-colors hover:bg-sky-50 hover:text-sky-700 dark:text-zinc-200 dark:hover:bg-zinc-800">
                                    <x-icon name="user-circle" class="h-4 w-4" /> Profil Saya
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-left text-sm font-medium text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-zinc-800">
                                        <x-icon name="logout" class="h-4 w-4" /> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary hidden sm:inline-flex">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-primary hidden sm:inline-flex">Daftar</a>
                        <a href="{{ route('login') }}" class="icon-btn sm:hidden" aria-label="Masuk">
                            <x-icon name="user" class="h-5 w-5" />
                        </a>
                    @endauth
                </nav>
            </div>

            <div class="border-t border-sky-100/60 px-4 py-2 md:hidden dark:border-zinc-800">
                <form action="{{ route('shop.catalog') }}" method="GET">
                    <div class="relative">
                        <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-sky-400" />
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk UMKM..." class="form-input pl-9">
                    </div>
                </form>
            </div>
        </header>

        <main class="animate-fade-in-up mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6">
            <x-alert />
            {{ $slot }}
        </main>

        <footer class="relative mt-10 overflow-hidden border-t border-sky-100 bg-gradient-to-b from-white to-sky-50/80 dark:border-zinc-800 dark:from-zinc-900 dark:to-zinc-950">
            <div class="pointer-events-none absolute -top-24 left-1/4 h-56 w-56 rounded-full bg-sky-200/30 blur-3xl dark:bg-sky-900/20"></div>
            <div class="pointer-events-none absolute -right-16 -bottom-24 h-64 w-64 rounded-full bg-blue-200/30 blur-3xl dark:bg-blue-900/20"></div>

            <div class="relative mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-4">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-blue-600 text-white shadow-lg shadow-sky-500/30">
                            <x-icon name="building-storefront" class="h-5 w-5" />
                        </span>
                        <span class="text-base font-bold text-zinc-900 dark:text-white">CIBER<span class="text-sky-500"> DC</span></span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">
                        {{ \App\Models\Setting::get('site.tagline', 'Marketplace & Distribution Center UMKM Kota Depok') }}
                    </p>
                </div>
                <div>
                    <p class="text-sm font-bold text-zinc-900 dark:text-white">Jelajahi</p>
                    <ul class="mt-3 space-y-2 text-sm text-zinc-500 dark:text-zinc-400">
                        <li><a href="{{ route('shop.catalog') }}" class="inline-block transition-all duration-200 hover:translate-x-1 hover:text-sky-600">Katalog Produk</a></li>
                        <li><a href="{{ route('register.umkm') }}" class="inline-block transition-all duration-200 hover:translate-x-1 hover:text-sky-600">Daftar sebagai UMKM</a></li>
                        <li><a href="{{ route('register') }}" class="inline-block transition-all duration-200 hover:translate-x-1 hover:text-sky-600">Daftar sebagai Pelanggan</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-bold text-zinc-900 dark:text-white">Kontak</p>
                    <ul class="mt-3 space-y-2 text-sm text-zinc-500 dark:text-zinc-400">
                        <li class="flex items-center gap-2"><x-icon name="map-pin" class="h-4 w-4 shrink-0 text-sky-400" /> {{ \App\Models\Setting::get('site.address', 'Depok, Jawa Barat') }}</li>
                        <li class="flex items-center gap-2"><x-icon name="phone" class="h-4 w-4 shrink-0 text-sky-400" /> {{ \App\Models\Setting::get('site.phone', '-') }}</li>
                        <li class="flex items-center gap-2"><x-icon name="envelope" class="h-4 w-4 shrink-0 text-sky-400" /> {{ \App\Models\Setting::get('site.email', '-') }}</li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-bold text-zinc-900 dark:text-white">Aplikasi</p>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">Pasang aplikasi di perangkat Anda untuk akses lebih cepat, bahkan saat offline.</p>
                    <button type="button" onclick="window.promptPwaInstall()" class="btn-primary mt-4">
                        <x-icon name="device-phone-mobile" class="h-4 w-4" />
                        Pasang Aplikasi
                    </button>
                </div>
            </div>
            <div class="relative border-t border-sky-100/80 py-4 text-center text-xs text-zinc-400 dark:border-zinc-800 dark:text-zinc-500">
                &copy; {{ now()->year }} CIBER Kota Depok. Seluruh hak cipta dilindungi.
            </div>
        </footer>
    </div>

    {{-- Floating scroll-to-top --}}
    <button
        x-show="scrolled" x-cloak
        x-transition:enter="transition ease-[cubic-bezier(0.34,1.56,0.64,1)] duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-75"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-end="opacity-0 translate-y-4 scale-75"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="fixed right-5 bottom-5 z-40 flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 to-blue-600 text-white shadow-xl shadow-sky-500/40 transition-transform hover:scale-110 active:scale-95"
        aria-label="Kembali ke atas"
    >
        <x-icon name="chevron-down" class="h-5 w-5 rotate-180" />
    </button>
</body>
</html>

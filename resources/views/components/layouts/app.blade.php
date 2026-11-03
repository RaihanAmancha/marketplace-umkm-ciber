@props(['title' => ''])

@php
    $user = auth()->user();
    $role = $user->roleEnum();
    $isSuperAdmin = $role === \App\Enums\UserRole::SuperAdmin;
    $isAdminArea = in_array($role, [\App\Enums\UserRole::SuperAdmin, \App\Enums\UserRole::WebsiteAdmin], true);
    $isFinance = $role === \App\Enums\UserRole::Finance;
    $isDc = $role === \App\Enums\UserRole::DcOfficer;
    $isChairman = $role === \App\Enums\UserRole::Chairman;
    $isUmkm = $role === \App\Enums\UserRole::UmkmMember;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body x-data="{ sidebarOpen: false, scrolled: false }" @scroll.window.passive="scrolled = window.scrollY > 400">
    <div id="nav-progress"></div>

    <div class="flex min-h-screen">
        {{-- Mobile overlay --}}
        <div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-sky-950/40 backdrop-blur-sm lg:hidden"></div>

        {{-- Sidebar --}}
        <aside
            class="glass fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r !border-sky-100/80 transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] lg:translate-x-0 dark:!border-zinc-800"
            :class="{ 'translate-x-0': sidebarOpen }"
        >
            <div class="flex h-16 shrink-0 items-center gap-2.5 border-b border-sky-100/80 px-5 dark:border-zinc-800">
                <span class="animate-float flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-blue-600 text-white shadow-lg shadow-sky-500/40">
                    <x-icon name="building-storefront" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold text-zinc-900 dark:text-white">CIBER<span class="text-sky-500"> DC</span></p>
                    <p class="truncate text-[11px] font-medium text-sky-600/70 dark:text-sky-400/70">{{ $role->label() }}</p>
                </div>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto p-3" data-stagger>
                @if ($isAdminArea)
                    <x-sidebar-link :href="route('admin.dashboard')" icon="home" :active="request()->routeIs('admin.dashboard')">Dashboard</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.umkm.index')" icon="building-storefront" :active="request()->routeIs('admin.umkm.*')">UMKM</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.verifications.index')" icon="clipboard-document-check" :active="request()->routeIs('admin.verifications.*')">Verifikasi Produk</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.products.index')" icon="cube" :active="request()->routeIs('admin.products.*')">Produk</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.categories.index')" icon="squares-2x2" :active="request()->routeIs('admin.categories.*')">Kategori</x-sidebar-link>
                @endif

                @if ($isFinance || $isSuperAdmin)
                    <p class="px-3 pt-4 pb-1 text-[11px] font-bold tracking-wider text-sky-400 uppercase dark:text-sky-600">Keuangan</p>
                    @if ($isFinance)
                        <x-sidebar-link :href="route('finance.dashboard')" icon="home" :active="request()->routeIs('finance.dashboard')">Dashboard</x-sidebar-link>
                    @endif
                    <x-sidebar-link :href="route('finance.payments.index')" icon="banknotes" :active="request()->routeIs('finance.payments.*')">Verifikasi Pembayaran</x-sidebar-link>
                    <x-sidebar-link :href="route('finance.transactions.index')" icon="wallet" :active="request()->routeIs('finance.transactions.*')">Transaksi</x-sidebar-link>
                    <x-sidebar-link :href="route('finance.invoices.index')" icon="document-text" :active="request()->routeIs('finance.invoices.*')">Invoice</x-sidebar-link>
                    <x-sidebar-link :href="route('finance.revenues.index')" icon="receipt-percent" :active="request()->routeIs('finance.revenues.*')">Pendapatan UMKM</x-sidebar-link>
                @endif

                @if ($isDc || $isSuperAdmin)
                    <p class="px-3 pt-4 pb-1 text-[11px] font-bold tracking-wider text-sky-400 uppercase dark:text-sky-600">Distribution Center</p>
                    @if ($isDc)
                        <x-sidebar-link :href="route('dc.dashboard')" icon="home" :active="request()->routeIs('dc.dashboard')">Dashboard</x-sidebar-link>
                    @endif
                    <x-sidebar-link :href="route('dc.incoming.index')" icon="inbox-arrow-down" :active="request()->routeIs('dc.incoming.*')">Barang Masuk</x-sidebar-link>
                    <x-sidebar-link :href="route('dc.outgoing.index')" icon="arrow-up-tray" :active="request()->routeIs('dc.outgoing.*')">Barang Keluar</x-sidebar-link>
                    <x-sidebar-link :href="route('dc.inventories.index')" icon="archive-box" :active="request()->routeIs('dc.inventories.*')">Inventori</x-sidebar-link>
                    <x-sidebar-link :href="route('dc.stock-movements.index')" icon="arrow-path" :active="request()->routeIs('dc.stock-movements.*')">Pergerakan Stok</x-sidebar-link>
                    <x-sidebar-link :href="route('dc.schedules.index')" icon="calendar-days" :active="request()->routeIs('dc.schedules.*')">Jadwal Distribusi</x-sidebar-link>
                    <x-sidebar-link :href="route('dc.orders.index')" icon="shopping-bag" :active="request()->routeIs('dc.orders.*')">Pesanan</x-sidebar-link>
                    <x-sidebar-link :href="route('dc.warehouses.index')" icon="home" :active="request()->routeIs('dc.warehouses.*')">Gudang</x-sidebar-link>
                @endif

                @if ($isChairman)
                    <x-sidebar-link :href="route('chairman.dashboard')" icon="home" :active="request()->routeIs('chairman.dashboard')">Dashboard</x-sidebar-link>
                @endif

                @if ($isUmkm)
                    <x-sidebar-link :href="route('umkm.dashboard')" icon="home" :active="request()->routeIs('umkm.dashboard')">Dashboard</x-sidebar-link>
                    <x-sidebar-link :href="route('umkm.profile.show')" icon="building-storefront" :active="request()->routeIs('umkm.profile.*')">Profil Usaha</x-sidebar-link>
                    @if ($user->hasApprovedUmkm())
                        <x-sidebar-link :href="route('umkm.products.index')" icon="cube" :active="request()->routeIs('umkm.products.*')">Produk Saya</x-sidebar-link>
                        <x-sidebar-link :href="route('umkm.sales.index')" icon="shopping-bag" :active="request()->routeIs('umkm.sales.*')">Penjualan</x-sidebar-link>
                        <x-sidebar-link :href="route('umkm.revenues.index')" icon="banknotes" :active="request()->routeIs('umkm.revenues.*')">Pendapatan</x-sidebar-link>
                    @endif
                @endif

                @if (! $isUmkm)
                    <p class="px-3 pt-4 pb-1 text-[11px] font-bold tracking-wider text-sky-400 uppercase dark:text-sky-600">Lainnya</p>
                    <x-sidebar-link :href="route('reports.index')" icon="chart-bar" :active="request()->routeIs('reports.*')">Laporan</x-sidebar-link>
                @endif

                @if ($isSuperAdmin)
                    <x-sidebar-link :href="route('admin.users.index')" icon="users" :active="request()->routeIs('admin.users.*')">Pengguna</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.audit-logs.index')" icon="clock" :active="request()->routeIs('admin.audit-logs.*')">Audit Log</x-sidebar-link>
                    <x-sidebar-link :href="route('admin.settings.edit')" icon="cog-6-tooth" :active="request()->routeIs('admin.settings.*')">Pengaturan</x-sidebar-link>
                @endif
            </nav>

            <div class="border-t border-sky-100/80 p-3 dark:border-zinc-800">
                <a href="{{ route('home') }}" class="group/mp flex items-center gap-3 rounded-xl bg-gradient-to-r from-sky-50 to-blue-50 px-3 py-2.5 text-sm font-semibold text-sky-700 transition-all duration-200 hover:from-sky-100 hover:to-blue-100 hover:shadow-md hover:shadow-sky-100 dark:from-zinc-800 dark:to-zinc-800 dark:text-sky-300 dark:hover:from-zinc-700 dark:hover:to-zinc-700 dark:hover:shadow-none">
                    <x-icon name="shopping-cart" class="h-5 w-5 transition-transform duration-200 group-hover/mp:scale-110" />
                    Lihat Marketplace
                    <x-icon name="chevron-right" class="ml-auto h-4 w-4 transition-transform duration-200 group-hover/mp:translate-x-1" />
                </a>
            </div>
        </aside>

        {{-- Main --}}
        <div class="flex min-w-0 flex-1 flex-col lg:pl-64">
            <header class="glass sticky top-0 z-20 flex h-16 items-center gap-3 border-b !border-sky-100/80 px-4 sm:px-6 dark:!border-zinc-800">
                <button type="button" @click="sidebarOpen = true" class="icon-btn lg:hidden" aria-label="Buka menu">
                    <x-icon name="bars-3" class="h-5 w-5" />
                </button>

                <h1 class="page-title min-w-0 flex-1 truncate text-base sm:text-lg">{{ $title }}</h1>

                <button type="button" @click="$store.theme.toggle()" class="icon-btn" aria-label="Ganti tema">
                    <span x-show="!$store.theme.dark" class="inline-flex"><x-icon name="moon" class="h-5 w-5" /></span>
                    <span x-show="$store.theme.dark" x-cloak class="inline-flex"><x-icon name="sun" class="h-5 w-5" /></span>
                </button>

                <x-notification-bell />

                <div x-data="{ open: false }" class="relative">
                    <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-xl px-2 py-1.5 transition-all duration-200 hover:bg-sky-100/70 dark:hover:bg-zinc-800">
                        <span class="flex h-8 w-8 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-sky-400 to-blue-600 text-sm font-bold text-white shadow-md shadow-sky-500/30 ring-2 ring-white dark:ring-zinc-800">
                            @if ($user->avatar_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                            @else
                                {{ str($user->name)->substr(0, 1)->upper() }}
                            @endif
                        </span>
                        <span class="hidden max-w-32 truncate text-sm font-semibold text-zinc-700 sm:block dark:text-zinc-200">{{ $user->name }}</span>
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
                            <p class="truncate text-sm font-bold text-zinc-900 dark:text-white">{{ $user->name }}</p>
                            <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $user->email }}</p>
                        </div>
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
            </header>

            <main class="animate-fade-in-up flex-1 p-4 sm:p-6">
                <x-alert />
                {{ $slot }}
            </main>
        </div>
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

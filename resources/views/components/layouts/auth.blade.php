@props(['title' => ''])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body>
    <div id="nav-progress"></div>

    <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden px-4 py-10">
        {{-- Decorative floating gradient blobs --}}
        <div class="pointer-events-none absolute -top-32 -left-24 h-96 w-96 animate-[float_9s_ease-in-out_infinite] rounded-full bg-gradient-to-br from-sky-300/40 to-blue-300/25 blur-3xl dark:from-sky-800/25 dark:to-blue-900/15"></div>
        <div class="pointer-events-none absolute -right-24 -bottom-32 h-96 w-96 animate-[float_11s_ease-in-out_1.5s_infinite] rounded-full bg-gradient-to-br from-blue-300/35 to-sky-200/25 blur-3xl dark:from-blue-900/20 dark:to-sky-950/15"></div>
        <div class="pointer-events-none absolute top-1/3 right-1/4 h-40 w-40 animate-[float_7s_ease-in-out_0.8s_infinite] rounded-full bg-sky-200/40 blur-2xl dark:bg-sky-900/15"></div>

        <a href="{{ route('home') }}" class="animate-fade-in-up group relative mb-6 flex items-center gap-2.5">
            <span class="animate-float flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-blue-600 text-white shadow-xl shadow-sky-500/40 transition-transform duration-300 group-hover:scale-110">
                <x-icon name="building-storefront" class="h-6 w-6" />
            </span>
            <span class="text-xl font-bold text-zinc-900 dark:text-white">CIBER<span class="text-sky-500"> DC</span></span>
        </a>

        <div class="glass animate-fade-in-up relative w-full {{ $attributes->get('width', 'max-w-md') }} rounded-3xl p-6 !shadow-2xl !shadow-sky-900/10 sm:p-8" style="animation-delay: 0.1s">
            <x-alert />
            {{ $slot }}
        </div>

        <p class="animate-fade-in relative mt-6 text-center text-xs text-zinc-400 dark:text-zinc-500" style="animation-delay: 0.3s">
            &copy; {{ now()->year }} CIBER Kota Depok — Marketplace & Distribution Center UMKM
        </p>
    </div>
</body>
</html>

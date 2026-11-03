<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['title' => 'Offline'])
</head>
<body>
    <div class="flex min-h-screen flex-col items-center justify-center px-4 text-center">
        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-zinc-100 text-zinc-400 dark:bg-zinc-800 dark:text-zinc-500">
            <x-icon name="exclamation-triangle" class="h-8 w-8" />
        </span>
        <h1 class="mt-5 text-xl font-bold text-zinc-900 dark:text-white">Anda sedang offline</h1>
        <p class="mt-2 max-w-sm text-sm text-zinc-500 dark:text-zinc-400">
            Koneksi internet tidak tersedia. Beberapa halaman yang pernah dibuka masih dapat diakses dari cache.
        </p>
        <button onclick="window.location.reload()" class="btn-primary mt-6">
            <x-icon name="arrow-path" class="h-4 w-4" />
            Coba Lagi
        </button>
    </div>
</body>
</html>

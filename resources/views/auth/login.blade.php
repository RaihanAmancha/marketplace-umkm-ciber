<x-layouts.auth title="Masuk">
    <h1 class="text-xl font-bold text-zinc-900 dark:text-white">Selamat datang kembali</h1>
    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Masuk untuk melanjutkan ke akun Anda.</p>

    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
        @csrf

        <x-input label="Alamat Email" name="email" type="email" required autofocus autocomplete="email" placeholder="nama@email.com" />
        <x-input label="Kata Sandi" name="password" type="password" required autocomplete="current-password" placeholder="••••••••" />

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-zinc-300 text-sky-600 focus:ring-sky-500 dark:border-zinc-600 dark:bg-zinc-800">
                Ingat saya
            </label>
            <a href="{{ route('password.request') }}" class="text-sm font-medium text-sky-600 hover:text-sky-700 dark:text-sky-400">Lupa kata sandi?</a>
        </div>

        <button type="submit" class="btn-primary w-full">Masuk</button>
    </form>

    <div class="mt-6 border-t border-zinc-100 pt-4 text-center text-sm text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-medium text-sky-600 hover:text-sky-700 dark:text-sky-400">Daftar sebagai pelanggan</a>
        atau
        <a href="{{ route('register.umkm') }}" class="font-medium text-sky-600 hover:text-sky-700 dark:text-sky-400">daftar sebagai UMKM</a>
    </div>
</x-layouts.auth>

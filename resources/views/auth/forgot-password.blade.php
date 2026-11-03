<x-layouts.auth title="Lupa Kata Sandi">
    <h1 class="text-xl font-bold text-zinc-900 dark:text-white">Lupa kata sandi?</h1>
    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
        Masukkan alamat email Anda dan kami akan mengirim tautan untuk mengatur ulang kata sandi.
    </p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf

        <x-input label="Alamat Email" name="email" type="email" required autofocus placeholder="nama@email.com" />

        <button type="submit" class="btn-primary w-full">Kirim Tautan Reset</button>
    </form>

    <div class="mt-6 border-t border-zinc-100 pt-4 text-center text-sm text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">
        <a href="{{ route('login') }}" class="font-medium text-sky-600 hover:text-sky-700 dark:text-sky-400">Kembali ke halaman masuk</a>
    </div>
</x-layouts.auth>

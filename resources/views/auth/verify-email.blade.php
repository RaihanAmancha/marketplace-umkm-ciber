<x-layouts.auth title="Verifikasi Email">
    <h1 class="text-xl font-bold text-zinc-900 dark:text-white">Verifikasi email Anda</h1>
    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
        Kami telah mengirim tautan verifikasi ke <span class="font-medium">{{ auth()->user()->email }}</span>.
        Klik tautan tersebut untuk memverifikasi akun Anda.
    </p>

    <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
        @csrf
        <button type="submit" class="btn-primary w-full">Kirim Ulang Email Verifikasi</button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-3">
        @csrf
        <button type="submit" class="btn-secondary w-full">Keluar</button>
    </form>
</x-layouts.auth>

<x-layouts.auth title="Reset Kata Sandi">
    <h1 class="text-xl font-bold text-zinc-900 dark:text-white">Atur ulang kata sandi</h1>
    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Buat kata sandi baru untuk akun Anda.</p>

    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <x-input label="Alamat Email" name="email" type="email" required :value="$email" />
        <x-input label="Kata Sandi Baru" name="password" type="password" required autofocus hint="Minimal 8 karakter, kombinasi huruf dan angka." />
        <x-input label="Ulangi Kata Sandi Baru" name="password_confirmation" type="password" required />

        <button type="submit" class="btn-primary w-full">Simpan Kata Sandi Baru</button>
    </form>
</x-layouts.auth>

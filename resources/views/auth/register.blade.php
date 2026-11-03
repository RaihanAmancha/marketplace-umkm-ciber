<x-layouts.auth title="Daftar Pelanggan">
    <h1 class="text-xl font-bold text-zinc-900 dark:text-white">Buat akun pelanggan</h1>
    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Belanja produk UMKM Kota Depok dengan mudah.</p>

    <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
        @csrf

        <x-input label="Nama Lengkap" name="name" required autofocus autocomplete="name" placeholder="Nama lengkap Anda" />
        <x-input label="Alamat Email" name="email" type="email" required autocomplete="email" placeholder="nama@email.com" />
        <x-input label="Nomor Telepon" name="phone" type="tel" autocomplete="tel" placeholder="08xxxxxxxxxx" />
        <x-input label="Kata Sandi" name="password" type="password" required autocomplete="new-password" hint="Minimal 8 karakter, kombinasi huruf dan angka." />
        <x-input label="Ulangi Kata Sandi" name="password_confirmation" type="password" required autocomplete="new-password" />

        <button type="submit" class="btn-primary w-full">Daftar Sekarang</button>
    </form>

    <div class="mt-6 border-t border-zinc-100 pt-4 text-center text-sm text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">
        Punya usaha UMKM?
        <a href="{{ route('register.umkm') }}" class="font-medium text-sky-600 hover:text-sky-700 dark:text-sky-400">Daftar sebagai anggota UMKM</a>
        <br>
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-medium text-sky-600 hover:text-sky-700 dark:text-sky-400">Masuk</a>
    </div>
</x-layouts.auth>

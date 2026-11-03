<x-layouts.auth title="Daftar UMKM" width="max-w-2xl">
    <h1 class="text-xl font-bold text-zinc-900 dark:text-white">Pendaftaran Anggota UMKM</h1>
    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
        Daftarkan usaha Anda untuk menitipkan produk di Distribution Center CIBER Kota Depok.
        Pendaftaran akan diverifikasi oleh admin.
    </p>

    <form method="POST" action="{{ route('register.umkm.store') }}" class="mt-6 space-y-6">
        @csrf

        <div>
            <h2 class="mb-3 text-sm font-semibold tracking-wider text-zinc-400 uppercase dark:text-zinc-500">Data Pemilik</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-input label="Nama Pemilik" name="name" required autofocus placeholder="Nama lengkap" />
                <x-input label="Alamat Email" name="email" type="email" required placeholder="nama@email.com" />
                <x-input label="Nomor Telepon" name="phone" type="tel" required placeholder="08xxxxxxxxxx" />
                <div></div>
                <x-input label="Kata Sandi" name="password" type="password" required hint="Minimal 8 karakter, kombinasi huruf dan angka." />
                <x-input label="Ulangi Kata Sandi" name="password_confirmation" type="password" required />
            </div>
        </div>

        <div>
            <h2 class="mb-3 text-sm font-semibold tracking-wider text-zinc-400 uppercase dark:text-zinc-500">Data Usaha</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-input label="Nama Usaha" name="business_name" required placeholder="Contoh: Dapur Rahma" />
                <x-select label="Jenis Usaha" name="business_type" required>
                    <option value="">Pilih jenis usaha</option>
                    @foreach (['Kuliner', 'Fashion', 'Kerajinan', 'Kesehatan', 'Agribisnis', 'Jasa', 'Lainnya'] as $type)
                        <option value="{{ $type }}" @selected(old('business_type') === $type)>{{ $type }}</option>
                    @endforeach
                </x-select>
                <div class="sm:col-span-2">
                    <x-textarea label="Deskripsi Usaha" name="description" rows="3" placeholder="Ceritakan singkat tentang usaha Anda" />
                </div>
                <div class="sm:col-span-2">
                    <x-textarea label="Alamat Usaha" name="address" rows="2" required placeholder="Alamat lengkap usaha" />
                </div>
                <x-input label="Kota" name="city" required value="Depok" />
                <x-input label="Provinsi" name="province" required value="Jawa Barat" />
                <x-input label="Kode Pos" name="postal_code" placeholder="16xxx" />
                <x-input label="Telepon Usaha" name="business_phone" type="tel" required placeholder="08xxxxxxxxxx" />
                <x-input label="Email Usaha" name="business_email" type="email" placeholder="Opsional" />
                <x-input label="Nomor NIB" name="nib_number" placeholder="Nomor Induk Berusaha (opsional)" hint="Dokumen legalitas dapat diunggah setelah pendaftaran." />
            </div>
        </div>

        <button type="submit" class="btn-primary w-full">Daftarkan UMKM Saya</button>
    </form>

    <div class="mt-6 border-t border-zinc-100 pt-4 text-center text-sm text-zinc-500 dark:border-zinc-800 dark:text-zinc-400">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-medium text-sky-600 hover:text-sky-700 dark:text-sky-400">Masuk</a>
    </div>
</x-layouts.auth>

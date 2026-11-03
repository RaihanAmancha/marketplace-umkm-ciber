<x-layouts.app title="Tambah Pengguna">
    <div class="mx-auto max-w-2xl">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Tambah Pengguna</h2>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Buat akun untuk staf atau pengguna baru.</p>

            <form method="POST" action="{{ route('admin.users.store') }}" class="mt-6 grid gap-4 sm:grid-cols-2">
                @csrf

                <x-input label="Nama Lengkap" name="name" required />
                <x-input label="Alamat Email" name="email" type="email" required />
                <x-input label="Nomor Telepon" name="phone" type="tel" />
                <x-select label="Peran" name="role_id" required>
                    <option value="">Pilih peran</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected((int) old('role_id') === $role->id)>{{ $role->name }}</option>
                    @endforeach
                </x-select>
                <x-input label="Kata Sandi" name="password" type="password" required hint="Minimal 8 karakter, kombinasi huruf dan angka." />
                <x-input label="Ulangi Kata Sandi" name="password_confirmation" type="password" required />

                <label class="flex items-center gap-2 text-sm text-zinc-600 sm:col-span-2 dark:text-zinc-300">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-zinc-300 text-sky-600 focus:ring-sky-500 dark:border-zinc-600 dark:bg-zinc-800">
                    Akun aktif
                </label>

                <div class="flex justify-end gap-2 sm:col-span-2">
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

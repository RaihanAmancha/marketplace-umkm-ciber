@php
    $layout = auth()->user()->isCustomer() ? 'layouts.shop' : 'layouts.app';
@endphp

<x-dynamic-component :component="$layout" title="Profil Saya">
    <div class="mx-auto max-w-2xl space-y-6">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Informasi Akun</h2>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Perbarui data diri dan foto profil Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div class="flex items-center gap-4">
                    <span class="flex h-16 w-16 items-center justify-center overflow-hidden rounded-full bg-sky-100 text-xl font-bold text-sky-700 dark:bg-sky-950 dark:text-sky-300">
                        @if ($user->avatar_path)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($user->avatar_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            {{ str($user->name)->substr(0, 1)->upper() }}
                        @endif
                    </span>
                    <div class="flex-1">
                        <x-input label="Foto Profil" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp" hint="JPG, PNG, atau WEBP. Maks 2MB." />
                    </div>
                </div>

                <x-input label="Nama Lengkap" name="name" required :value="$user->name" />
                <x-input label="Alamat Email" name="email" type="email" required :value="$user->email" />
                <x-input label="Nomor Telepon" name="phone" type="tel" :value="$user->phone" />

                <div class="flex justify-end">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Ubah Kata Sandi</h2>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Gunakan kata sandi yang kuat dan unik.</p>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <x-input label="Kata Sandi Saat Ini" name="current_password" type="password" required autocomplete="current-password" />
                <x-input label="Kata Sandi Baru" name="password" type="password" required autocomplete="new-password" hint="Minimal 8 karakter, kombinasi huruf dan angka." />
                <x-input label="Ulangi Kata Sandi Baru" name="password_confirmation" type="password" required autocomplete="new-password" />

                <div class="flex justify-end">
                    <button type="submit" class="btn-primary">Perbarui Kata Sandi</button>
                </div>
            </form>
        </div>
    </div>
</x-dynamic-component>

<x-layouts.app title="Edit Profil Usaha">
    <div class="mx-auto max-w-3xl">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Edit Profil Usaha</h2>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                Perubahan pada profil yang berstatus ditolak/revisi akan otomatis diajukan ulang untuk persetujuan.
            </p>

            <form method="POST" action="{{ route('umkm.profile.update') }}" enctype="multipart/form-data" class="mt-6 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PATCH')

                <x-input label="Nama Usaha" name="business_name" required :value="$profile->business_name" />
                <x-select label="Jenis Usaha" name="business_type" required>
                    @foreach (['Kuliner', 'Fashion', 'Kerajinan', 'Kesehatan', 'Agribisnis', 'Jasa', 'Lainnya'] as $type)
                        <option value="{{ $type }}" @selected(old('business_type', $profile->business_type) === $type)>{{ $type }}</option>
                    @endforeach
                </x-select>

                <div class="sm:col-span-2">
                    <x-textarea label="Deskripsi Usaha" name="description" rows="3" :value="$profile->description" />
                </div>
                <div class="sm:col-span-2">
                    <x-textarea label="Alamat Usaha" name="address" rows="2" required :value="$profile->address" />
                </div>

                <x-input label="Kota" name="city" required :value="$profile->city" />
                <x-input label="Provinsi" name="province" required :value="$profile->province" />
                <x-input label="Kode Pos" name="postal_code" :value="$profile->postal_code" />
                <x-input label="Telepon Usaha" name="phone" type="tel" required :value="$profile->phone" />
                <x-input label="Email Usaha" name="email" type="email" :value="$profile->email" />
                <x-input label="Nomor NIB" name="nib_number" :value="$profile->nib_number" />

                <div class="sm:col-span-2">
                    <x-input label="Logo Usaha" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp" hint="JPG/PNG/WEBP maks 2MB." />
                </div>

                <div class="flex justify-end gap-2 sm:col-span-2">
                    <a href="{{ route('umkm.profile.show') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

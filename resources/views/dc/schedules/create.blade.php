<x-layouts.app title="Buat Jadwal Distribusi">
    <div class="mx-auto max-w-3xl">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Buat Jadwal Distribusi</h2>

            <form method="POST" action="{{ route('dc.schedules.store') }}" class="mt-6">
                @csrf

                @include('dc.schedules._form', ['schedule' => null])

                <div class="mt-6 flex justify-end gap-2">
                    <a href="{{ route('dc.schedules.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

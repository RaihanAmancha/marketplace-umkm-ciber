<x-layouts.app title="Edit Jadwal Distribusi">
    <div class="mx-auto max-w-3xl">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Edit Jadwal: {{ $schedule->code }}</h2>

            <form method="POST" action="{{ route('dc.schedules.update', $schedule) }}" class="mt-6">
                @csrf
                @method('PUT')

                @include('dc.schedules._form', ['schedule' => $schedule])

                <div class="mt-6 flex justify-end gap-2">
                    <a href="{{ route('dc.schedules.show', $schedule) }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

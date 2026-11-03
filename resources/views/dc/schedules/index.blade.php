<x-layouts.app title="Jadwal Distribusi">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('dc.schedules.index') }}">
            <select name="status" onchange="this.form.submit()" class="form-input !w-auto">
                <option value="">Semua Status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($activeStatus === $status)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('dc.schedules.create') }}" class="btn-primary">
            <x-icon name="plus" class="h-4 w-4" /> Buat Jadwal
        </a>
    </div>

    <div class="card overflow-hidden">
        @if ($schedules->isEmpty())
            <x-empty-state icon="calendar-days" title="Belum ada jadwal distribusi">
                <a href="{{ route('dc.schedules.create') }}" class="btn-primary">Buat Jadwal</a>
            </x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">Kode</th>
                            <th class="table-th">Judul</th>
                            <th class="table-th">Tanggal</th>
                            <th class="table-th">Tujuan</th>
                            <th class="table-th">Pesanan</th>
                            <th class="table-th">Status</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($schedules as $schedule)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td font-medium">{{ $schedule->code }}</td>
                                <td class="table-td">{{ $schedule->title }}</td>
                                <td class="table-td">{{ $schedule->scheduled_date->translatedFormat('d M Y') }}</td>
                                <td class="table-td max-w-48"><p class="line-clamp-1">{{ $schedule->destination }}</p></td>
                                <td class="table-td">{{ $schedule->orders_count }}</td>
                                <td class="table-td"><x-badge :color="$schedule->status->color()">{{ $schedule->status->label() }}</x-badge></td>
                                <td class="table-td text-right">
                                    <a href="{{ route('dc.schedules.show', $schedule) }}" class="btn-secondary !px-2.5 !py-1.5" aria-label="Detail">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $schedules->links() }}</div>
        @endif
    </div>
</x-layouts.app>

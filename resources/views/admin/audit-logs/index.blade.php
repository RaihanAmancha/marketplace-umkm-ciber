<x-layouts.app title="Audit Log">
    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="relative min-w-56 flex-1 sm:max-w-sm">
            <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-zinc-400" />
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari deskripsi atau nama pengguna..." class="form-input pl-9">
        </div>
        <select name="event" onchange="this.form.submit()" class="form-input !w-auto max-w-56">
            <option value="">Semua Aktivitas</option>
            @foreach ($events as $event)
                <option value="{{ $event->value }}" @selected($activeEvent === $event)>{{ $event->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-secondary">Cari</button>
    </form>

    <div class="card overflow-hidden">
        @if ($logs->isEmpty())
            <x-empty-state icon="clock" title="Belum ada catatan audit" />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">Waktu</th>
                            <th class="table-th">Pengguna</th>
                            <th class="table-th">Aktivitas</th>
                            <th class="table-th">Deskripsi</th>
                            <th class="table-th">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($logs as $log)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td whitespace-nowrap">{{ $log->created_at->translatedFormat('d M Y H:i:s') }}</td>
                                <td class="table-td">{{ $log->user->name ?? 'Sistem/Tamu' }}</td>
                                <td class="table-td"><x-badge color="indigo">{{ $log->event->label() }}</x-badge></td>
                                <td class="table-td max-w-md">
                                    <p class="line-clamp-2">{{ $log->description }}</p>
                                </td>
                                <td class="table-td">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $logs->links() }}</div>
        @endif
    </div>
</x-layouts.app>

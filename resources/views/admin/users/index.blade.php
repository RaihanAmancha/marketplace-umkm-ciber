<x-layouts.app title="Manajemen Pengguna">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-1 flex-wrap items-center gap-2 sm:max-w-lg">
            <div class="relative min-w-48 flex-1">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-zinc-400" />
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau email..." class="form-input pl-9">
            </div>
            <select name="role" onchange="this.form.submit()" class="form-input !w-auto">
                <option value="">Semua Peran</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}" @selected($activeRole === $role)>{{ $role->label() }}</option>
                @endforeach
            </select>
        </form>

        <a href="{{ route('admin.users.create') }}" class="btn-primary">
            <x-icon name="plus" class="h-4 w-4" /> Tambah Pengguna
        </a>
    </div>

    <div class="card overflow-hidden">
        @if ($users->isEmpty())
            <x-empty-state icon="users" title="Tidak ada pengguna" />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">Pengguna</th>
                            <th class="table-th">Peran</th>
                            <th class="table-th">Login Terakhir</th>
                            <th class="table-th">Status</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($users as $user)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-sky-100 text-sm font-bold text-sky-700 dark:bg-sky-950 dark:text-sky-300">
                                            {{ str($user->name)->substr(0, 1)->upper() }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate font-medium text-zinc-900 dark:text-white">{{ $user->name }}</p>
                                            <p class="truncate text-xs text-zinc-400">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-td"><x-badge color="indigo">{{ $user->role->name }}</x-badge></td>
                                <td class="table-td">{{ $user->last_login_at?->diffForHumans() ?? 'Belum pernah' }}</td>
                                <td class="table-td">
                                    <x-badge :color="$user->is_active ? 'sky' : 'red'">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                                </td>
                                <td class="table-td">
                                    <div class="flex justify-end gap-1.5">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn-secondary !px-2.5 !py-1.5" aria-label="Edit">
                                            <x-icon name="pencil-square" class="h-4 w-4" />
                                        </a>
                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                                                @csrf
                                                <button type="submit" class="btn-secondary !px-2.5 !py-1.5" aria-label="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                    <x-icon :name="$user->is_active ? 'x-circle' : 'check'" class="h-4 w-4" />
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-danger !px-2.5 !py-1.5" aria-label="Hapus">
                                                    <x-icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $users->links() }}</div>
        @endif
    </div>
</x-layouts.app>

{{--
    Shared report shell: period filter, summary cards, export buttons, and a
    data table built from $headings + $exportRows produced by ReportService.
--}}
@php
    $routeName = request()->route()->getName();
@endphp

<x-layouts.app :title="$title">
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <form method="GET" action="{{ route($routeName) }}" class="flex flex-wrap items-end gap-2">
            <div>
                <label class="form-label" for="dari">Dari</label>
                <input type="date" id="dari" name="dari" value="{{ $from->toDateString() }}" class="form-input !w-auto">
            </div>
            <div>
                <label class="form-label" for="sampai">Sampai</label>
                <input type="date" id="sampai" name="sampai" value="{{ $until->toDateString() }}" class="form-input !w-auto">
            </div>
            <button type="submit" class="btn-secondary">Terapkan</button>
        </form>

        <div class="flex gap-2">
            <a href="{{ route($routeName, ['dari' => $from->toDateString(), 'sampai' => $until->toDateString(), 'format' => 'pdf']) }}" class="btn-secondary">
                <x-icon name="document-arrow-down" class="h-4 w-4" /> PDF
            </a>
            <a href="{{ route($routeName, ['dari' => $from->toDateString(), 'sampai' => $until->toDateString(), 'format' => 'xlsx']) }}" class="btn-primary">
                <x-icon name="arrow-down-tray" class="h-4 w-4" /> Excel
            </a>
        </div>
    </div>

    <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-{{ min(4, count($summary)) }}">
        @foreach ($summary as $label => $value)
            <div class="card p-5">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $label }}</p>
                <p class="mt-1 text-xl font-bold text-zinc-900 dark:text-white">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="card overflow-hidden">
        @if (count($exportRows) === 0)
            <x-empty-state icon="chart-bar" title="Tidak ada data pada periode ini" description="Coba ubah rentang tanggal laporan." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            @foreach ($headings as $heading)
                                <th class="table-th">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($exportRows as $row)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                @foreach ($row as $cell)
                                    <td class="table-td">
                                        {{ is_float($cell) ? rupiah($cell) : $cell }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layouts.app>

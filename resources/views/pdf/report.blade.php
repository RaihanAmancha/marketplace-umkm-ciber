<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #27272a; margin: 24px; }
        h1 { font-size: 16px; margin: 0; }
        .muted { color: #71717a; }
        .header { border-bottom: 2px solid #0284c7; padding-bottom: 10px; margin-bottom: 14px; }
        .brand { font-size: 12px; font-weight: bold; color: #0284c7; }
        .summary { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
        .summary td { border: 1px solid #e4e4e7; padding: 6px 8px; }
        .summary .label { color: #71717a; font-size: 9px; }
        .summary .value { font-size: 12px; font-weight: bold; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #0284c7; color: #fff; text-align: left; padding: 5px 6px; font-size: 9px; }
        table.data td { border-bottom: 1px solid #e4e4e7; padding: 5px 6px; }
        table.data tr:nth-child(even) td { background: #fafafa; }
        .footer { margin-top: 16px; font-size: 8px; color: #a1a1aa; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">CIBER Distribution Center — Kota Depok</div>
        <h1>{{ $title }}</h1>
        <p class="muted" style="margin: 4px 0 0;">
            Periode: {{ $period['from']->translatedFormat('d F Y') }} — {{ $period['until']->translatedFormat('d F Y') }}
        </p>
    </div>

    <table class="summary">
        <tr>
            @foreach ($summary as $label => $value)
                <td>
                    <div class="label">{{ $label }}</div>
                    <div class="value">{{ $value }}</div>
                </td>
            @endforeach
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                @foreach ($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($exportRows as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ is_float($cell) ? 'Rp'.number_format($cell, 0, ',', '.') : $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) }}" style="text-align: center; padding: 16px;">Tidak ada data pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak {{ now()->translatedFormat('d F Y H:i') }} oleh {{ auth()->user()->name ?? 'Sistem' }} — {{ config('app.name') }}
    </div>
</body>
</html>

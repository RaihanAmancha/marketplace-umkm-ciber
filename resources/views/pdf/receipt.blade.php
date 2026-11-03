<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $receipt->receipt_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #27272a; margin: 28px; }
        .brand { font-size: 14px; font-weight: bold; color: #0284c7; }
        .muted { color: #71717a; }
        .box { border: 2px solid #0284c7; border-radius: 8px; padding: 18px; margin-top: 14px; }
        .title { text-align: center; font-size: 16px; font-weight: bold; letter-spacing: 2px; color: #0284c7; margin-bottom: 12px; }
        table { width: 100%; }
        td { padding: 4px 0; vertical-align: top; }
        .label { width: 32%; color: #71717a; }
        .amount { font-size: 16px; font-weight: bold; color: #0284c7; }
        .footer { margin-top: 16px; font-size: 9px; color: #a1a1aa; text-align: center; }
    </style>
</head>
<body>
    <div class="brand">CIBER Distribution Center — Kota Depok</div>
    <div class="muted">{{ \App\Models\Setting::get('site.address', 'Depok, Jawa Barat') }}</div>

    <div class="box">
        <div class="title">KWITANSI PEMBAYARAN</div>
        <table>
            <tr><td class="label">Nomor Kwitansi</td><td>: {{ $receipt->receipt_number }}</td></tr>
            <tr><td class="label">Tanggal</td><td>: {{ $receipt->issued_at->translatedFormat('d F Y H:i') }}</td></tr>
            <tr><td class="label">Diterima dari</td><td>: {{ $order->recipient_name }}</td></tr>
            <tr><td class="label">Untuk pembayaran</td><td>: Pesanan {{ $order->order_number }} ({{ $order->items->count() }} jenis produk)</td></tr>
            <tr><td class="label">Metode</td><td>: {{ $receipt->payment->method->label() }}</td></tr>
            <tr><td class="label">Jumlah</td><td class="amount">: Rp{{ number_format((float) $receipt->amount, 0, ',', '.') }}</td></tr>
        </table>
    </div>

    <div class="footer">
        Kwitansi ini dibuat otomatis oleh sistem setelah pembayaran diverifikasi dan sah tanpa tanda tangan.
    </div>
</body>
</html>

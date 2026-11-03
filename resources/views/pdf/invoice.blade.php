<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #27272a; margin: 28px; }
        .brand { font-size: 15px; font-weight: bold; color: #0284c7; }
        .muted { color: #71717a; }
        .row { width: 100%; }
        .header-table { width: 100%; border-bottom: 2px solid #0284c7; padding-bottom: 12px; margin-bottom: 16px; }
        .invoice-title { font-size: 20px; font-weight: bold; text-align: right; }
        .meta-table { width: 100%; margin-bottom: 18px; }
        .meta-table td { vertical-align: top; padding: 2px 0; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.items th { background: #0284c7; color: #fff; text-align: left; padding: 7px 8px; font-size: 10px; }
        table.items td { border-bottom: 1px solid #e4e4e7; padding: 7px 8px; }
        .totals { width: 40%; margin-left: 60%; border-collapse: collapse; }
        .totals td { padding: 4px 8px; }
        .totals .grand { font-size: 14px; font-weight: bold; border-top: 2px solid #0284c7; color: #0284c7; }
        .status { display: inline-block; padding: 3px 10px; border-radius: 10px; font-size: 10px; font-weight: bold; }
        .status-paid { background: #e0f2fe; color: #075985; }
        .status-unpaid { background: #fef3c7; color: #92400e; }
        .footer { margin-top: 22px; font-size: 9px; color: #a1a1aa; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td>
                <div class="brand">CIBER Distribution Center</div>
                <div class="muted">{{ \App\Models\Setting::get('site.address', 'Depok, Jawa Barat') }}</div>
                <div class="muted">{{ \App\Models\Setting::get('site.phone', '') }} · {{ \App\Models\Setting::get('site.email', '') }}</div>
            </td>
            <td class="invoice-title">
                INVOICE<br>
                <span style="font-size: 11px; font-weight: normal;" class="muted">{{ $invoice->invoice_number }}</span>
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td width="50%">
                <strong>Ditagihkan kepada:</strong><br>
                {{ $order->recipient_name }}<br>
                {{ $order->recipient_phone }}<br>
                {{ $order->shipping_address }}
            </td>
            <td width="50%" style="text-align: right;">
                <strong>No. Pesanan:</strong> {{ $order->order_number }}<br>
                <strong>Tanggal:</strong> {{ $invoice->created_at->translatedFormat('d F Y') }}<br>
                <strong>Jatuh Tempo:</strong> {{ $invoice->due_at->translatedFormat('d F Y H:i') }}<br>
                <span class="status {{ $invoice->status === \App\Enums\InvoiceStatus::Paid ? 'status-paid' : 'status-unpaid' }}">
                    {{ $invoice->status->label() }}
                </span>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Produk</th>
                <th>SKU</th>
                <th style="text-align: right;">Harga</th>
                <th style="text-align: right;">Qty</th>
                <th style="text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->product_sku }}</td>
                    <td style="text-align: right;">Rp{{ number_format((float) $item->price, 0, ',', '.') }}</td>
                    <td style="text-align: right;">{{ $item->quantity }}</td>
                    <td style="text-align: right;">Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td class="muted">Subtotal</td>
            <td style="text-align: right;">Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="muted">Ongkos Kirim</td>
            <td style="text-align: right;">Rp{{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="grand">TOTAL</td>
            <td class="grand" style="text-align: right;">Rp{{ number_format((float) $invoice->amount, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        Pembayaran dilakukan melalui QRIS atas nama {{ \App\Models\Setting::get('payment.qris_merchant_name', 'CIBER Kota Depok') }}.
        Invoice ini dibuat otomatis oleh sistem dan sah tanpa tanda tangan.
    </div>
</body>
</html>

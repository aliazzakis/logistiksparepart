<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $delivery->kode }} - {{ $customer->nama }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; padding: 20px; }
        .invoice { max-width: 800px; margin: 0 auto; background: white; padding: 40px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 3px solid #6366f1; }
        .company h1 { color: #6366f1; font-size: 24px; margin-bottom: 5px; }
        .company p { color: #666; font-size: 12px; }
        .invoice-info { text-align: right; }
        .invoice-info h2 { color: #333; font-size: 28px; margin-bottom: 10px; }
        .invoice-info p { color: #666; font-size: 13px; margin-bottom: 3px; }
        .parties { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .party { width: 48%; }
        .party h3 { color: #6366f1; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
        .party p { color: #333; font-size: 14px; margin-bottom: 5px; }
        .party .name { font-weight: 600; font-size: 16px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #6366f1; color: white; padding: 12px; text-align: left; font-size: 12px; text-transform: uppercase; }
        td { padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        tr:hover { background: #f9f9f9; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-section { display: flex; justify-content: flex-end; }
        .total-table { width: 300px; }
        .total-table td { padding: 8px 12px; }
        .total-table .grand-total td { background: #6366f1; color: white; font-size: 16px; font-weight: 600; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; text-align: center; color: #888; font-size: 12px; }
        .status { display: inline-block; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-in_progress { background: #dbeafe; color: #2563eb; }
        .status-delivered { background: #d1fae5; color: #059669; }
        @media print {
            body { background: white; padding: 0; }
            .invoice { box-shadow: none; padding: 20px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="invoice">
        <div class="header">
            <div class="company">
                <h1>🚛 Logistik Sparepart</h1>
                <p>Sistem Logistik & Pengiriman</p>
                <p>{{ $delivery->depot->alamat }}</p>
            </div>
            <div class="invoice-info">
                <h2>INVOICE</h2>
                <p><strong>No:</strong> INV-{{ $delivery->kode }}-{{ $customer->id }}</p>
                <p><strong>Tanggal:</strong> {{ $delivery->tanggal->format('d F Y') }}</p>
                <p><strong>Status:</strong> <span class="status status-{{ $delivery->status }}">{{ ucfirst(str_replace('_', ' ', $delivery->status)) }}</span></p>
            </div>
        </div>

        <div class="parties">
            <div class="party">
                <h3>Dari</h3>
                <p class="name">{{ $delivery->depot->nama }}</p>
                <p>{{ $delivery->depot->alamat }}</p>
            </div>
            <div class="party">
                <h3>Kepada</h3>
                <p class="name">{{ $customer->nama }}</p>
                <p>{{ $customer->alamat }}</p>
                @if($customer->telepon)<p>📞 {{ $customer->telepon }}</p>@endif
                @if($customer->email)<p>✉️ {{ $customer->email }}</p>@endif
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Kode</th>
                    <th>Nama Sparepart</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Harga Satuan</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->sparepart->kode }}</td>
                    <td>{{ $item->sparepart->nama }}</td>
                    <td class="text-center">{{ $item->qty }}</td>
                    <td class="text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            <table class="total-table">
                <tr>
                    <td>Subtotal</td>
                    <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>PPN (0%)</td>
                    <td class="text-right">Rp 0</td>
                </tr>
                <tr class="grand-total">
                    <td>TOTAL</td>
                    <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>Terima kasih atas kepercayaan Anda!</p>
            <p>Invoice ini dicetak secara otomatis oleh sistem.</p>
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 30px; background: #6366f1; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
            🖨️ Cetak Invoice
        </button>
        <button onclick="window.close()" style="padding: 10px 30px; background: #64748b; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; margin-left: 10px;">
            ✕ Tutup
        </button>
    </div>
</body>
</html>

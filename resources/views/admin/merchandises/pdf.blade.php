<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Merchandise CUBE-IT 2026</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #202124;
            margin: 18px;
        }
        .header {
            border-bottom: 3px solid #ECB200;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0 0 4px 0;
            font-size: 18px;
            color: #06234D;
        }
        .header p {
            margin: 0;
            color: #5F6368;
            font-size: 11px;
        }
        .meta {
            margin-bottom: 14px;
            font-size: 10px;
            color: #5F6368;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #DADCE0;
            padding: 7px 8px;
            text-align: left;
        }
        th {
            background-color: #243994;
            color: #FFFFFF;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .status-ok {
            color: #008A00;
            font-weight: bold;
        }
        .status-low {
            color: #9A7400;
            font-weight: bold;
        }
        .status-out {
            color: #E3000F;
            font-weight: bold;
        }
        .summary {
            margin-top: 14px;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Inventaris Merchandise — CUBE-IT 2026</h1>
        <p>Faculty of Computer Science Tech Expo &amp; Merch Catalog &bull; Universitas Pamulang</p>
    </div>

    <div class="meta">
        Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB &nbsp;|&nbsp;
        Total Item: {{ $merchandises->count() }} &nbsp;|&nbsp;
        Total Unit Stok: {{ $totalStock }}
    </div>

    <table>
        <thead>
            <tr>
                <th scope="col" class="text-center" style="width: 4%;">No</th>
                <th scope="col" style="width: 10%;">ID Barang</th>
                <th scope="col" style="width: 26%;">Nama Barang</th>
                <th scope="col" style="width: 11%;">Kategori</th>
                <th scope="col" style="width: 23%;">Event Terkait</th>
                <th scope="col" class="text-right" style="width: 11%;">Harga</th>
                <th scope="col" class="text-center" style="width: 6%;">Stok</th>
                <th scope="col" class="text-center" style="width: 9%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($merchandises as $index => $item)
                @php
                    $statusClass = match ($item->stock_status) {
                        \App\Models\Merchandise::STATUS_SOLD_OUT => 'status-out',
                        \App\Models\Merchandise::STATUS_LOW_STOCK => 'status-low',
                        default => 'status-ok',
                    };
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->id_barang }}</strong></td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->event_terkait }}</td>
                    <td class="text-right">{{ $item->formatted_price }}</td>
                    <td class="text-center">{{ $item->stok }}</td>
                    <td class="text-center"><span class="{{ $statusClass }}">{{ $item->stock_status }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <strong>Total Estimasi Nilai Inventaris:</strong> Rp {{ number_format($totalValuation, 0, ',', '.') }}
    </div>
</body>
</html>

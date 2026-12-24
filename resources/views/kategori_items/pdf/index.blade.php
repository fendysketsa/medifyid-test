<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kategori {{$kategori->kode}}</title>
    <style>
        @page {
            margin: 18mm 15mm 22mm 15mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10pt;
            color: #222;
        }
        h2 {
            margin: 0 0 4px 0;
            font-size: 16pt;
        }
        .subtitle {
            color: #555;
            margin-bottom: 14px;
            font-size: 9pt;
        }
        table.info {
            margin-bottom: 16px;
            border-collapse: collapse;
        }
        table.info th, table.info td {
            padding: 5px 10px 5px 0;
            text-align: left;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
        }
        table.items th, table.items td {
            border: 1px solid #999;
            padding: 6px 8px;
            text-align: left;
            font-size: 9pt;
        }
        table.items th {
            background-color: #eef3f7;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #999;
            padding-top: 6px;
            font-size: 8pt;
            color: #555;
            text-align: right;
        }
    </style>
</head>
<body>
    <h2>Laporan Kategori Item</h2>
    <div class="subtitle">Medify</div>

    <table class="info">
        <tr>
            <th>Nama Kategori</th>
            <td>: {{$kategori->nama}}</td>
        </tr>
        <tr>
            <th>Kode Kategori</th>
            <td>: {{$kategori->kode}}</td>
        </tr>
    </table>

    <h3>Item dalam Kategori</h3>
    <table class="items">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 14%;">Kode</th>
                <th>Nama Item</th>
                <th style="width: 12%;">Jenis</th>
                <th style="width: 15%;" class="text-right">Harga Beli</th>
                <th style="width: 15%;" class="text-right">Harga Jual</th>
                <th style="width: 16%;">Supplier</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori->masterItems as $index => $item)
            <tr>
                <td>{{$index + 1}}</td>
                <td>{{$item->kode}}</td>
                <td>{{$item->nama}}</td>
                <td>{{$item->jenis}}</td>
                <td class="text-right">{{number_format($item->harga_beli)}}</td>
                <td class="text-right">{{number_format($item->harga_jual)}}</td>
                <td>{{$item->supplier}}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Belum ada item pada kategori ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{$printedAt}}
    </div>
</body>
</html>

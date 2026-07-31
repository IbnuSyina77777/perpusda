<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Perpustakaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h2, .header h3, .header p {
            margin: 0;
            padding: 0;
        }
        .header h2 { font-size: 18px; margin-bottom: 5px; }
        .header h3 { font-size: 16px; font-weight: normal; margin-bottom: 5px; }
        .info-filter {
            margin-bottom: 15px;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer {
            margin-top: 30px;
            text-align: right;
            padding-right: 50px;
        }
        .ttd-area {
            margin-top: 60px;
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>PERPUSTAKAAN DIGITAL SMK DHARMA AGUNG</h2>
        <h3>Laporan Sirkulasi Peminjaman Buku</h3>
        <p>Dicetak pada: {{ date('d F Y H:i') }}</p>
    </div>

    <div class="info-filter">
        <strong>Filter Laporan:</strong><br>
        @if(request('dari_tanggal') && request('sampai_tanggal'))
            Periode: {{ \Carbon\Carbon::parse(request('dari_tanggal'))->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse(request('sampai_tanggal'))->format('d/m/Y') }}<br>
        @endif
        @if(request('status'))
            Status: {{ ucfirst(request('status')) }}<br>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="12%">Tgl Pinjam</th>
                <th width="20%">Peminjam</th>
                <th width="33%">Judul Buku</th>
                <th width="15%">Status</th>
                <th width="15%" class="text-right">Denda</th>
            </tr>
        </thead>
        <tbody>
            @php $totalDenda = 0; @endphp
            @forelse($borrowings as $index => $b)
                @php $totalDenda += $b->denda; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $b->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>
                        {{ $b->user->name }}<br>
                        <span style="font-size:10px;color:#666;">{{ $b->user->nis_nip ?: '-' }}</span>
                    </td>
                    <td>
                        {{ \Illuminate\Support\Str::limit($b->book->judul, 40) }}<br>
                        <span style="font-size:10px;color:#666;">Kode: {{ $b->book->kode_buku }}</span>
                    </td>
                    <td>{{ $b->status_label }}</td>
                    <td class="text-right">Rp {{ number_format($b->denda, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data transaksi.</td>
                </tr>
            @endforelse
            <tr>
                <th colspan="5" class="text-right">Total Penerimaan Denda:</th>
                <th class="text-right">Rp {{ number_format($totalDenda, 0, ',', '.') }}</th>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui,</p>
        <p style="margin-bottom: 2px;">Kepala Perpustakaan</p>
        <div class="ttd-area">
            <strong>( .................................................. )</strong>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Layanan Human Capital</title>

    <style>
        @page {
            margin: 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #1e3a8a;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            color: #1e3a8a;
            margin: 0 0 7px;
        }

        .header h3 {
            margin: 0 0 5px;
        }

        .header p {
            margin: 0;
            color: #666;
        }

        .info {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #1e3a8a;
            color: white;
            padding: 10px 7px;
            border: 1px solid #ddd;
        }

        td {
            padding: 9px 7px;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: #f1f5f9;
        }

        .total {
            margin-top: 15px;
            font-weight: bold;
        }

        .footer {
            margin-top: 35px;
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>HUMAN CAPITAL PORTAL</h2>
        <h3>LAPORAN DATA LAYANAN HUMAN CAPITAL</h3>
        <p>Rekapitulasi Data Layanan</p>
    </div>

    <div class="info">
        <strong>Tanggal Cetak:</strong> {{ $tanggal }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Target Pengguna</th>
                <th>Slug</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($layanans as $layanan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $layanan->nama_layanan }}</td>
                    <td>{{ $layanan->kategori }}</td>
                    <td>{{ $layanan->target_pengguna }}</td>
                    <td>{{ $layanan->slug }}</td>
                    <td>{{ $layanan->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Belum ada data layanan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Total Data Layanan: {{ $layanans->count() }}
    </div>

    <div class="footer">
        <p>Dicetak pada {{ $tanggal }}</p>
        <br><br><br>
        <strong>Administrator Human Capital</strong>
    </div>

</body>
</html>

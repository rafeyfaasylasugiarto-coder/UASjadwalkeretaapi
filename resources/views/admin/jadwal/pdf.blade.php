<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Jadwal Kereta Api</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            color: #1e3a8a;
            font-size: 16px;
        }
        .header p {
            margin: 0;
            font-size: 10px;
            color: #64748b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            font-size: 10.5px;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .train-img {
            width: 68px;
            height: 45px;
            object-fit: cover;
            border-radius: 3px;
        }
        .footer {
            margin-top: 18px;
            font-size: 9.5px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA JADWAL KERETA API</h2>
        <p>Sistem Informasi Jadwal Kereta Api — Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 35px;">ID</th>
                <th style="width: 78px;">Gambar</th>
                <th>Nama Kereta</th>
                <th>Stasiun Asal</th>
                <th>Stasiun Tujuan</th>
                <th style="width: 85px;">Keberangkatan</th>
                <th style="width: 85px;">Kedatangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jadwals as $jadwal)
                @php
                    $fullImgPath = $jadwal->gambar_kereta
                        ? storage_path('app/public/kereta/' . $jadwal->gambar_kereta)
                        : null;
                @endphp
                <tr>
                    <td>{{ $jadwal->id }}</td>
                    <td>
                        @if ($fullImgPath && file_exists($fullImgPath))
                            <img src="{{ $fullImgPath }}" alt="{{ $jadwal->nama_kereta }}" class="train-img">
                        @else
                            <span style="color: #94a3b8; font-size: 9.5px;">Tidak ada gambar</span>
                        @endif
                    </td>
                    <td><strong>{{ $jadwal->nama_kereta }}</strong></td>
                    <td>{{ $jadwal->stasiun_asal }}</td>
                    <td>{{ $jadwal->stasiun_tujuan }}</td>
                    <td>{{ \Carbon\Carbon::parse($jadwal->jam_keberangkatan)->format('H:i') }} WIB</td>
                    <td>{{ \Carbon\Carbon::parse($jadwal->jam_kedatangan)->format('H:i') }} WIB</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 14px; color: #64748b;">
                        Belum ada data jadwal kereta api.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dibuat oleh: Rafeyfa Asyla (251011700425) — Rekayasa Web
    </div>
</body>
</html>
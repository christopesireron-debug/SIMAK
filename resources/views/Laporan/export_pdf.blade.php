<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Perencanaan dan Penganggaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .period {
            font-size: 12px;
            margin-bottom: 10px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            page-break-inside: auto;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            vertical-align: top;
        }

        th {
            background-color: #f5f5f5;
            text-align: center;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
        }

        .badge-primary {
            background-color: #007bff;
            color: white;
        }

        .badge-warning {
            background-color: #ffc107;
            color: black;
        }

        .section-title {
            margin-top: 25px;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: bold;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #eee;
            text-align: right;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">LAPORAN PERENCANAAN DAN PENGANGGARAN</div>
        <div class="period">
            Periode: {{ $start_date ? date('d/m/Y', strtotime($start_date)) : 'Awal' }}
            s/d {{ $end_date ? date('d/m/Y', strtotime($end_date)) : 'Sekarang' }}
            | Jenis: {{ ucfirst(str_replace('_', ' ', $jenis_laporan)) }}
        </div>
    </div>

    <!-- Perencanaan Program Section -->
    @if (in_array($jenis_laporan, ['semua', 'perencanaan']) && $perencanaan->count() > 0)
    <div class="section-title">PERENCANAAN PROGRAM</div>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Program</th>
                <th width="15%">Tujuan</th>
                <th width="15%">Kegiatan</th>
                <th width="10%">Anggaran</th>
                <th width="15%">Penanggung Jawab</th>
                <th width="10%">Waktu</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($perencanaan as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $item->nama_program }}</td>
                <td>{{ Str::limit($item->tujuan, 50) }}</td>
                <td>{{ Str::limit($item->kegiatan, 50) }}</td>
                <td class="text-right">Rp {{ number_format($item->anggaran, 0, ',', '.') }}</td>
                <td>{{ $item->penanggung_jawab }}</td>
                <td class="text-center">{{ $item->waktu }}</td>
                <td class="text-center">
                    <span class="badge badge-{{ $item->status == 'Disetujui' ? 'primary' : 'warning' }}">
                        {{ $item->status }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <table style="border: none;">
            <tr>
                <td width="80%" class="text-right"><strong>Total Anggaran Perencanaan:</strong></td>
                <td width="20%" class="text-right">Rp {{ number_format($perencanaan->sum('anggaran'), 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>
    @endif

    <!-- Penganggaran dan Realisasi Section -->
    @if (in_array($jenis_laporan, ['semua', 'penganggaran']) && $penganggaran->count() > 0)
    <div class="section-title">PENGANGGARAN DAN REALISASI</div>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th width="18%">Program</th>
                <th width="18%">Kegiatan</th>
                <th width="12%">Anggaran</th>
                <th width="12%">Realisasi</th>
                <th width="12%">Sisa</th>
                <th width="11%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penganggaran as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ date('d/m/Y', strtotime($item->tanggal)) }}</td>
                <td>{{ $item->nama_program }}</td>
                <td>{{ $item->nama_kegiatan }}</td>
                <td class="text-right">Rp {{ number_format($item->dana_kegiatan, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->dana_realisasi, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->dana_sisa, 0, ',', '.') }}</td>
                <td class="text-center">
                    <span class="badge badge-{{ $item->status == 'Selesai' ? 'primary' : 'warning' }}">
                        {{ $item->status }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <table style="border: none;">
            <tr>
                <td width="70%" class="text-right"><strong>Total Anggaran:</strong></td>
                <td width="30%" class="text-right">Rp {{ number_format($penganggaran->sum('dana_kegiatan'), 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="text-right"><strong>Total Realisasi:</strong></td>
                <td class="text-right">Rp {{ number_format($penganggaran->sum('dana_realisasi'), 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="text-right"><strong>Total Sisa Dana:</strong></td>
                <td class="text-right">Rp {{ number_format($penganggaran->sum('dana_sisa'), 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>
    @endif

    <div class="footer">
        Dicetak oleh: {{ Auth::user()->name ?? 'System' }} pada
        {{ \Carbon\Carbon::now('Asia/Jayapura')->format('d/m/Y H:i:s') }}
    </div>
</body>

</html>

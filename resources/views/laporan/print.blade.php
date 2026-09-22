<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Laporan Bumdesma Tarub LKD</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2,
        .header h3,
        .header p {
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 7px;
        }

        th {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .summary {
            margin-bottom: 15px;
        }

        .summary table {
            width: 50%;
        }

        .footer {
            margin-top: 50px;
            width: 100%;
        }

        .signature {
            width: 250px;
            margin-left: auto;
            text-align: center;
        }

        @media print {

            .no-print {
                display: none;
            }

            body {
                margin: 10mm;
            }

        }

    </style>

</head>


<body onload="window.print()">


<div class="header">

    <h2>BUMDESMA TARUB LKD</h2>

    <h3>LAPORAN PENGELOLAAN DATA NASABAH</h3>

    <p>

        @if($tahun)

            Tahun {{ $tahun }}

        @else

            Seluruh Tahun

        @endif

    </p>

</div>


<div class="summary">

    <table>

        <tr>
            <th>Total Nasabah</th>
            <td>{{ $totalNasabah }}</td>
        </tr>

        <tr>
            <th>Total Pengajuan</th>
            <td>
                Rp {{ number_format($totalPengajuan, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <th>Total Pencairan</th>
            <td>
                Rp {{ number_format($totalPencairan, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <th>Total Pengembalian</th>
            <td>
                Rp {{ number_format($totalPengembalian, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <th>Total Sisa</th>
            <td>
                Rp {{ number_format($totalSisa, 0, ',', '.') }}
            </td>
        </tr>

    </table>

</div>


<table>

    <thead>

        <tr>

            <th>No</th>

            <th>No. Nasabah</th>

            <th>Nama</th>

            <th>Pengajuan</th>

            <th>Pencairan</th>

            <th>Pengembalian</th>

            <th>Sisa</th>

        </tr>

    </thead>


    <tbody>

        @foreach($nasabah as $item)

            @php

                $jumlahPengajuan = $item->pengajuan
                    ->sum('jumlah_pengajuan');

                $jumlahPencairan = $item->pengajuan
                    ->sum(function ($pengajuan) {
                        return $pengajuan->pencairan?->jumlah_pencairan ?? 0;
                    });

                $jumlahPengembalian = $item->pengajuan
                    ->sum(function ($pengajuan) {

                        if (!$pengajuan->pencairan) {
                            return 0;
                        }

                        return $pengajuan->pencairan
                            ->pengembalian
                            ->sum('jumlah_bayar');

                    });

                $sisa = $jumlahPencairan - $jumlahPengembalian;

            @endphp


            <tr>

                <td>
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $item->no_nasabah }}
                </td>

                <td>
                    {{ $item->nama }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($jumlahPengajuan, 0, ',', '.') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($jumlahPencairan, 0, ',', '.') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($jumlahPengembalian, 0, ',', '.') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($sisa, 0, ',', '.') }}
                </td>

            </tr>

        @endforeach

    </tbody>

</table>


<div class="footer">

    <div class="signature">

        <p>
            Tarub, {{ date('d-m-Y') }}
        </p>

        <br><br><br>

        <strong>
            Pengelola Bumdesma Tarub LKD
        </strong>

    </div>

</div>


</body>

</html>
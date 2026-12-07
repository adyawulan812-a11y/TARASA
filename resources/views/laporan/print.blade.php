<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laporan Nasabah Tahun {{ $tahun }}</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --nz-primary: #1A5FB8;
            --nz-primary-dk: #124a94;
            --nz-primary-soft: #e3edfa;
            --nz-ink: #1a2c42;
            --nz-text: #34465c;
            --nz-muted: #5f6f82;
            --nz-line: #cfdbeb;
            --nz-green-dk: #157a52;
            --nz-violet: #6d4bb5;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Arial, sans-serif;
            font-size: 12px;
            color: var(--nz-text);
            margin: 30px;
        }

        /* ===== Tombol cetak (tidak ikut tercetak) ===== */
        .no-print {
            margin-bottom: 20px;
        }

        .btn-print {
            padding: 10px 18px;
            border: 0;
            border-radius: 10px;
            background: var(--nz-primary);
            color: #fff;
            font: 600 13px 'Plus Jakarta Sans', system-ui, Arial, sans-serif;
            cursor: pointer;
            transition: background-color .15s ease;
        }

        .btn-print:hover {
            background: var(--nz-primary-dk);
        }

        .btn-print:focus-visible {
            outline: 3px solid rgba(26, 95, 184, .3);
            outline-offset: 2px;
        }

        /* ===== Kop laporan ===== */
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 14px;
            border-bottom: 3px solid var(--nz-primary);
        }

        .header h2 {
            margin: 0;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: var(--nz-ink);
        }

        .header h3 {
            margin: 6px 0;
            font-size: 14px;
            font-weight: 700;
            color: var(--nz-primary-dk);
        }

        .header p {
            margin: 0;
            font-size: 12px;
            font-weight: 600;
            color: var(--nz-muted);
        }

        /* ===== Ringkasan ===== */
        .summary {
            margin-bottom: 25px;
        }

        .summary-table,
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-table th,
        .summary-table td,
        .data-table th,
        .data-table td {
            border: 1px solid var(--nz-line);
            padding: 8px 10px;
        }

        .summary-table th {
            width: 70%;
            text-align: left;
            font-weight: 600;
            background: var(--nz-primary-soft);
            color: var(--nz-primary-dk);
        }

        .summary-table td {
            width: 30%;
            text-align: center;
            font-weight: 800;
            font-size: 13px;
            color: var(--nz-ink);
        }

        /* ===== Judul bagian ===== */
        .section-title {
            margin: 22px 0 10px;
            padding-left: 10px;
            border-left: 4px solid var(--nz-primary);
            font-size: 14px;
            font-weight: 700;
            color: var(--nz-ink);
        }

        /* ===== Tabel data ===== */
        .data-table {
            margin-bottom: 25px;
            font-variant-numeric: tabular-nums;
        }

        .data-table th {
            text-align: center;
            font-weight: 700;
            background: var(--nz-primary-soft);
            color: var(--nz-primary-dk);
        }

        .data-table tbody tr:nth-child(even) td {
            background: #f6f9fd;
        }

        .data-table td:first-child {
            text-align: center;
            color: var(--nz-muted);
        }

        .data-table td.amount {
            text-align: right;
            white-space: nowrap;
            font-weight: 700;
            color: var(--nz-green-dk);
        }

        .data-table td.date {
            text-align: center;
            white-space: nowrap;
            color: var(--nz-violet);
        }

        .data-table td.empty {
            padding: 20px 10px;
            text-align: center;
            color: var(--nz-muted);
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        /* ===== Tanda tangan ===== */
        .signature {
            width: 250px;
            margin-left: auto;
            margin-top: 40px;
            text-align: center;
            page-break-inside: avoid;
        }

        .signature p {
            margin: 0 0 6px;
        }

        .signature-space {
            height: 70px;
        }

        .signature strong {
            color: var(--nz-ink);
        }

        @media print {

            body {
                margin: 0;
            }

            .no-print {
                display: none;
            }

            @page {
                size: A4 landscape;
                margin: 12mm;
            }

        }

        @media (prefers-reduced-motion: reduce) {
            .btn-print { transition: none; }
        }
    </style>

</head>


<body>

    {{-- TOMBOL PRINT --}}
    <div class="no-print">
        <button onclick="window.print()" class="btn-print">
            🖨 Cetak Laporan
        </button>
    </div>


    {{-- HEADER --}}
    <div class="header">
        <h2>BUMDESMA TARUB LKD</h2>
        <h3>LAPORAN REKAPITULASI DATA NASABAH DAN KELOMPOK</h3>
        <p>Tahun {{ $tahun }}</p>
    </div>


    {{-- RINGKASAN --}}
{{-- RINGKASAN --}}
<div class="summary">
    <table class="summary-table">
        <tr>
            <th>Total Nasabah</th>
            <td>{{ $totalNasabah }}</td>
        </tr>
        <tr>
            <th>Total Kelompok</th>
            <td>{{ $totalKelompok }}</td>
        </tr>
    </table>
</div>


    {{-- A. DATA NASABAH --}}
    <div class="section-title">A. Rekapitulasi Data Nasabah</div>

    <table class="data-table">

        <thead>
            <tr>
                <th width="4%">No</th>
                <th>No. Nasabah</th>
                <th>Nama Nasabah</th>
                <th>Kelompok</th>
                <th>Desa</th>
                <th>Jumlah Pengajuan</th>
                <th>Tanggal Pencairan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($nasabah as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->no_nasabah ?? '-' }}</td>
                    <td>{{ $item->nama ?? '-' }}</td>
                    <td>{{ $item->kelompok->nama_kelompok ?? '-' }}</td>
                    <td>{{ $item->desa ?? '-' }}</td>

                    <td class="amount">
                        @if($item->jumlah_pengajuan)
                            Rp {{ number_format($item->jumlah_pengajuan, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>

                    <td class="date">
                        @if($item->tanggal_pencairan)
                            {{ \Carbon\Carbon::parse($item->tanggal_pencairan)->locale('id')->translatedFormat('d F Y') }}
                        @else
                            -
                        @endif
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">
                        Tidak ada data nasabah pada tahun {{ $tahun }}.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>


    {{-- B. DATA KELOMPOK --}}
    <div class="section-title">B. Rekapitulasi Data Kelompok</div>

    <table class="data-table">

        <thead>
            <tr>
                <th width="4%">No</th>
                <th>Nama Kelompok</th>
                <th>Desa</th>
                <th>Ketua</th>
                <th>Jumlah Anggota</th>
                <th>Jumlah Pengajuan</th>
                <th>Tanggal Pencairan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($kelompok as $item)

                @php
                    // Total nominal pengajuan kelompok
                    $jumlahPengajuan = $item->nasabah->sum('jumlah_pengajuan');

                    // Tanggal pencairan terbaru dari nasabah dalam kelompok
                    $tanggalPencairan = $item->nasabah
                        ->pluck('tanggal_pencairan')
                        ->filter()
                        ->sortDesc()
                        ->first();
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_kelompok ?? '-' }}</td>
                    <td>{{ $item->desa ?? '-' }}</td>
                    <td>{{ $item->ketua ?? '-' }}</td>
                    <td style="text-align:center;">{{ $item->nasabah->count() }} orang</td>

                    <td class="amount">
                        @if($jumlahPengajuan > 0)
                            Rp {{ number_format($jumlahPengajuan, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>

                    <td class="date">
                        @if($tanggalPencairan)
                            {{ \Carbon\Carbon::parse($tanggalPencairan)->locale('id')->translatedFormat('d F Y') }}
                        @else
                            -
                        @endif
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="7" class="empty">
                        Tidak ada kelompok yang memiliki data nasabah pada tahun {{ $tahun }}.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>


    {{-- TANDA TANGAN --}}
    <div class="signature">
        <p>Tarub, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
        <p>Mengetahui,</p>
        <div class="signature-space"></div>
        <strong>BUMDesma Tarub LKD</strong>
    </div>

</body>

</html>

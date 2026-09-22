<?php

namespace App\Imports;

use App\Models\Nasabah;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PengajuanImport implements ToCollection, WithHeadingRow
{
    public $berhasil = 0;
    public $gagal = 0;
    public $pesan = [];

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {

            // SESUAIKAN DENGAN HEADER EXCEL
            $nama = trim((string) ($row['nama'] ?? ''));
            $jumlah = $row['jumlah_pengajuan'] ?? null;
            $tanggal = $row['tanggal_pencairan'] ?? null;

            // Lewati baris kosong
            if (
                $nama === '' &&
                ($jumlah === null || $jumlah === '') &&
                ($tanggal === null || $tanggal === '')
            ) {
                continue;
            }

            // Cek nama
            if ($nama === '') {
                $this->gagal++;
                $this->pesan[] = 'Nama nasabah kosong pada salah satu baris Excel.';
                continue;
            }

            // Cari nasabah berdasarkan nama
            $nasabah = Nasabah::whereRaw(
                'LOWER(TRIM(nama)) = ?',
                [strtolower($nama)]
            )->first();

            if (!$nasabah) {
                $this->gagal++;
                $this->pesan[] = "Nasabah '{$nama}' tidak ditemukan di database.";
                continue;
            }

            // Cek jumlah pengajuan
            if ($jumlah === null || $jumlah === '') {
                $this->gagal++;
                $this->pesan[] = "Jumlah pengajuan untuk '{$nama}' kosong.";
                continue;
            }

            // Bersihkan nominal
            $jumlah = $this->bersihkanNominal($jumlah);

            if (!is_numeric($jumlah)) {
                $this->gagal++;
                $this->pesan[] = "Jumlah pengajuan untuk '{$nama}' tidak valid.";
                continue;
            }

            // Format tanggal
            $tanggalPengajuan = $this->formatTanggal($tanggal);

            if (!$tanggalPengajuan) {
                $this->gagal++;
                $this->pesan[] = "Tanggal pengajuan untuk '{$nama}' tidak valid.";
                continue;
            }

            // Nomor pengajuan otomatis
            $nomorPengajuan = $this->generateNomorPengajuan();

            // Simpan ke database
            Pengajuan::create([
                'nasabah_id'        => $nasabah->id,
                'nomor_pengajuan'   => $nomorPengajuan,
                'tanggal_pengajuan' => $tanggalPengajuan,
                'jumlah_pengajuan'  => $jumlah,
                'tujuan'            => null,
                'status'            => 'Disetujui',
                'keterangan'        => 'Import Excel',
            ]);

            $this->berhasil++;
        }
    }

    /**
     * Membersihkan nominal dari Excel
     * Contoh:
     * 700.000      -> 700000
     * Rp 700.000   -> 700000
     * 1.500.000    -> 1500000
     */
    private function bersihkanNominal($jumlah)
{
    if ($jumlah === null || $jumlah === '') {
        return null;
    }

    // Kalau Excel sudah memberikan angka
    if (is_numeric($jumlah)) {
        return (float) $jumlah;
    }

    // Kalau formatnya "Rp 700.000"
    $jumlah = trim((string) $jumlah);

    $jumlah = str_ireplace('Rp', '', $jumlah);
    $jumlah = str_replace(' ', '', $jumlah);

    // Format Indonesia: 700.000 atau 1.500.000
    if (strpos($jumlah, '.') !== false) {
        $jumlah = str_replace('.', '', $jumlah);
    }

    // Hapus koma
    $jumlah = str_replace(',', '', $jumlah);

    return is_numeric($jumlah) ? (float) $jumlah : null;
}

    /**
     * Mengubah tanggal Excel menjadi format Y-m-d
     */
    private function formatTanggal($tanggal)
    {
        if ($tanggal === null || trim((string) $tanggal) === '') {
            return null;
        }

        $tanggal = trim((string) $tanggal);

        // Jika Excel menyimpan tanggal sebagai angka
        if (is_numeric($tanggal)) {
            try {
                return ExcelDate::excelToDateTimeObject(
                    (float) $tanggal
                )->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        // Jika tanggal berupa teks
        try {
            return Carbon::parse($tanggal)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Membuat nomor pengajuan otomatis
     * PGJ-0001
     * PGJ-0002
     * PGJ-0003
     * dst.
     */
    private function generateNomorPengajuan()
    {
        $last = Pengajuan::orderByDesc('id')->first();

        if (!$last) {
            $nomor = 1;
        } else {

            preg_match(
                '/(\d+)$/',
                $last->nomor_pengajuan,
                $matches
            );

            if (isset($matches[1])) {
                $nomor = ((int) $matches[1]) + 1;
            } else {
                $nomor = $last->id + 1;
            }
        }

        do {

            $nomorPengajuan = 'PGJ-' .
                str_pad(
                    $nomor,
                    4,
                    '0',
                    STR_PAD_LEFT
                );

            $exists = Pengajuan::where(
                'nomor_pengajuan',
                $nomorPengajuan
            )->exists();

            if ($exists) {
                $nomor++;
            }

        } while ($exists);

        return $nomorPengajuan;
    }
}
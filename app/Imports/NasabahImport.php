<?php

namespace App\Imports;

use App\Models\Nasabah;
use App\Models\Kelompok;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class NasabahImport implements ToModel, WithHeadingRow
{
    private $nomorNasabah;

    public function __construct()
    {
        // Cari nomor nasabah terbesar yang sudah ada
        $nomorTerakhir = Nasabah::orderByRaw('CAST(no_nasabah AS UNSIGNED) DESC')
            ->value('no_nasabah');

        // Kalau belum ada data, mulai dari 39
        if (!$nomorTerakhir) {
            $this->nomorNasabah = 39;
        } else {
            $this->nomorNasabah = ((int) $nomorTerakhir) + 1;
        }
    }

    public function model(array $row)
    {
        // =========================
        // NIK
        // =========================
        $nik = !empty($row['nik'])
            ? trim((string) $row['nik'])
            : null;

        // Kalau NIK sudah ada, jangan masukkan lagi
        if ($nik && Nasabah::where('nik', $nik)->exists()) {
            return null;
        }

        // =========================
        // KELOMPOK
        // =========================
        $namaKelompok = trim($row['nama_kelompok'] ?? '');

        $kelompok = null;

        if ($namaKelompok !== '') {

            $kelompok = Kelompok::whereRaw(
                'LOWER(TRIM(nama_kelompok)) = ?',
                [strtolower($namaKelompok)]
            )->first();

            // Kalau kelompok belum ada, otomatis dibuat
            if (!$kelompok) {
                $kelompok = Kelompok::create([
                    'nama_kelompok' => $namaKelompok,
                    'desa' => $row['desa'] ?? null,
                    'ketua' => null,
                    'jumlah_anggota' => 0,
                ]);
            }
        }

        // =========================
        // NOMOR NASABAH OTOMATIS
        // =========================
        $noNasabah = str_pad(
            $this->nomorNasabah,
            3,
            '0',
            STR_PAD_LEFT
        );

        $this->nomorNasabah++;

        // =========================
        // SIMPAN NASABAH
        // =========================
        return new Nasabah([
            'no_nasabah' => $noNasabah,
            'nik' => $nik,
            'nama' => $row['nama'] ?? '',
            'nama_kelompok' => $namaKelompok,
            'kelompok_id' => $kelompok?->id,

            // TANGGAL PENCAIRAN
            'tanggal_pencairan' => $this->formatTanggal(
                $row['tanggal_pencairan'] ?? null
            ),

            'alamat' => $row['alamat'] ?? null,
            'ahli_waris' => $row['nama_suami_istri'] ?? null,
            'desa' => $row['desa'] ?? null,
            'pekerjaan' => $row['pekerjaan'] ?? null,
            'status' => 'Aktif',
            'keterangan' => $row['keterangan'] ?? null,

            // JUMLAH PENGAJUAN
            'jumlah_pengajuan' => !empty($row['jumlah_pengajuan'])
                ? (int) $row['jumlah_pengajuan']
                : 0,
        ]);
    }

    // =========================
    // FORMAT TANGGAL EXCEL
    // =========================
    private function formatTanggal($tanggal)
    {
        if ($tanggal === null || trim((string) $tanggal) === '') {
            return null;
        }

        $tanggal = trim((string) $tanggal);

        // Jika Excel memberikan angka serial
        // contoh: 39701
        if (is_numeric($tanggal)) {
            try {
                return Date::excelToDateTimeObject(
                    (float) $tanggal
                )->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        // Jika Excel memberikan tanggal dalam bentuk teks
        // contoh: 12 Januari 2026 / 12-01-2026 / 12/01/2026
        try {
            return Carbon::parse($tanggal)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
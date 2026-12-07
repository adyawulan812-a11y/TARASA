<?php

namespace App\Imports;

use App\Models\Nasabah;
use App\Models\Kelompok;
use App\Models\RiwayatPengajuan;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Row;

class NasabahImport implements OnEachRow, WithHeadingRow
{
    private $nomorNasabah;

    public function __construct()
    {
        $nomorTerakhir = Nasabah::orderByRaw(
            'CAST(no_nasabah AS UNSIGNED) DESC'
        )->value('no_nasabah');

        $this->nomorNasabah = $nomorTerakhir
            ? ((int) $nomorTerakhir) + 1
            : 39;
    }

    public function headingRow(): int
    {
        return 1;
    }

    public function onRow(Row $row)
    {
        $data = $this->normalisasiHeading($row->toArray());

        // =====================================
        // AMBIL DATA DARI EXCEL
        // =====================================

        $nik = !empty($data['nik'])
            ? trim((string) $data['nik'])
            : null;

        $nama = trim((string) ($data['nama'] ?? ''));

        if ($nama === '') {
            return;
        }

        // Nomor nasabah dari Excel
        $noNasabahExcel = $this->formatNoNasabah(
            $data['no_nasabah'] ?? null
        );

        // Nominal pengajuan
        $jumlahPengajuan = $this->formatNominal(
            $data['jumlah_pengajuan'] ?? null
        );

        // Tanggal pencairan
        $tanggal = $this->formatTanggal(
            $data['tanggal_pencairan']
            ?? $data['tgl_pencairan']
            ?? null
        );

        // Data lainnya
        $alamat = trim((string) ($data['alamat'] ?? ''));
        $pekerjaan = trim((string) ($data['pekerjaan'] ?? ''));
        $ahliWaris = trim((string) ($data['nama_suami_istri'] ?? ''));
        $keterangan = trim((string) ($data['keterangan'] ?? ''));
        $desa = trim((string) ($data['desa'] ?? ''));

        DB::transaction(function () use (
            $data,
            $nik,
            $nama,
            $noNasabahExcel,
            $jumlahPengajuan,
            $tanggal,
            $alamat,
            $pekerjaan,
            $ahliWaris,
            $keterangan,
            $desa
        ) {

            // =====================================
            // CARI ATAU BUAT KELOMPOK
            // =====================================

            $namaKelompok = trim(
                (string) ($data['nama_kelompok'] ?? '')
            );

            $kelompok = null;

            if ($namaKelompok !== '') {

                $kelompok = Kelompok::whereRaw(
                    'LOWER(TRIM(nama_kelompok)) = ?',
                    [strtolower($namaKelompok)]
                )->first();

                if (!$kelompok) {
                    $kelompok = Kelompok::create([
                        'nama_kelompok' => $namaKelompok,
                        'desa' => $desa ?: null,
                        'jumlah_anggota' => 0,
                    ]);
                }
            }

            // =====================================
            // CARI NASABAH BERDASARKAN NIK
            // JIKA NIK KOSONG, GUNAKAN NO NASABAH
            // =====================================

            $nasabah = null;

            if ($nik !== null && $nik !== '') {
                $nasabah = Nasabah::where('nik', $nik)->first();
            }

            if (!$nasabah && $noNasabahExcel !== null) {
                $nasabah = Nasabah::where(
                    'no_nasabah',
                    $noNasabahExcel
                )->first();
            }

            // =====================================
            // SIAPKAN DATA NASABAH
            // =====================================

            $dataNasabah = [
                'nama' => $nama,
            ];

            if ($nik !== null && $nik !== '') {
                $dataNasabah['nik'] = $nik;
            }

            if ($alamat !== '') {
                $dataNasabah['alamat'] = $alamat;
            }

            if ($pekerjaan !== '') {
                $dataNasabah['pekerjaan'] = $pekerjaan;
            }

            if ($ahliWaris !== '') {
                $dataNasabah['ahli_waris'] = $ahliWaris;
            }

            if ($keterangan !== '') {
                $dataNasabah['keterangan'] = $keterangan;
            }

            if ($desa !== '') {
                $dataNasabah['desa'] = $desa;
            }

            if ($namaKelompok !== '') {
                $dataNasabah['nama_kelompok'] = $namaKelompok;
            }

            if ($kelompok) {
                $dataNasabah['kelompok_id'] = $kelompok->id;
            }

            // =====================================
            // BUAT NASABAH BARU ATAU PERBARUI
            // =====================================

            if (!$nasabah) {

                // Gunakan nomor dari Excel jika tersedia.
                // Jika kosong, buat nomor otomatis.
                $noNasabah = $noNasabahExcel;

                if (!$noNasabah) {
                    $noNasabah = str_pad(
                        $this->nomorNasabah,
                        3,
                        '0',
                        STR_PAD_LEFT
                    );

                    $this->nomorNasabah++;
                }

                // Cegah nomor nasabah ganda.
                $nomorSudahAda = Nasabah::where(
                    'no_nasabah',
                    $noNasabah
                )->exists();

                if ($nomorSudahAda) {
                    throw new \RuntimeException(
                        "Nomor nasabah {$noNasabah} sudah digunakan."
                    );
                }

                $dataNasabah['no_nasabah'] = $noNasabah;

                // Simpan tanggal dan nominal terbaru
                if ($tanggal !== null) {
                    $dataNasabah['tanggal_pencairan'] = $tanggal;
                }

                if ($jumlahPengajuan > 0) {
                    $dataNasabah['jumlah_pengajuan'] = $jumlahPengajuan;
                }

                $nasabah = Nasabah::create($dataNasabah);

            } else {

                // Perbarui data utama tanpa menghapus riwayat lama.
                // Kolom tanggal dan nominal di tabel nasabah
                // mengikuti tanggal pencairan paling baru.

                $tanggalLama = $nasabah->tanggal_pencairan;

                $tanggalLama = $tanggalLama
                    ? Carbon::parse($tanggalLama)->format('Y-m-d')
                    : null;

                $tanggalLebihBaru = $tanggal !== null
                    && (
                        $tanggalLama === null
                        || $tanggal >= $tanggalLama
                    );

                if ($tanggalLebihBaru) {
                    $dataNasabah['tanggal_pencairan'] = $tanggal;

                    if ($jumlahPengajuan > 0) {
                        $dataNasabah['jumlah_pengajuan'] = $jumlahPengajuan;
                    }
                }

                $nasabah->update($dataNasabah);
            }

            // =====================================
            // SIMPAN RIWAYAT PENGAJUAN
            // =====================================

            if ($jumlahPengajuan > 0 && $tanggal !== null) {

                // Cek agar tidak terjadi duplikasi
                // berdasarkan nasabah, tanggal, dan nominal.

                $riwayatSudahAda = RiwayatPengajuan::where(
                    'nasabah_id',
                    $nasabah->id
                )
                ->whereDate('tanggal_pencairan', $tanggal)
                ->where('nominal_pengajuan', $jumlahPengajuan)
                ->exists();

                if (!$riwayatSudahAda) {

                    RiwayatPengajuan::create([
                        'nasabah_id' => $nasabah->id,
                        'nominal_pengajuan' => $jumlahPengajuan,
                        'tanggal_pencairan' => $tanggal,
                        'keterangan' => $keterangan ?: null,
                    ]);
                }
            }
        });
    }

    // =====================================
    // NORMALISASI HEADING EXCEL
    // =====================================

    private function normalisasiHeading(array $row)
    {
        $hasil = [];

        foreach ($row as $key => $value) {

            $key = str_replace("\xC2\xA0", ' ', (string) $key);

            $key = strtolower(trim($key));

            $key = preg_replace('/[^a-z0-9]+/', '_', $key);

            $key = trim($key, '_');

            $hasil[$key] = $value;
        }

        return $hasil;
    }

    // =====================================
    // FORMAT NOMOR NASABAH
    // =====================================

    private function formatNoNasabah($nomor)
    {
        if ($nomor === null || trim((string) $nomor) === '') {
            return null;
        }

        $nomor = trim((string) $nomor);

        // Hilangkan karakter selain angka.
        $nomor = preg_replace('/[^0-9]/', '', $nomor);

        if ($nomor === '') {
            return null;
        }

        return str_pad($nomor, 3, '0', STR_PAD_LEFT);
    }

    // =====================================
    // FORMAT NOMINAL
    // =====================================

    private function formatNominal($nominal)
    {
        if ($nominal === null || trim((string) $nominal) === '') {
            return 0;
        }

        if (is_numeric($nominal)) {
            return (float) $nominal;
        }

        $nominal = preg_replace(
            '/[^0-9]/',
            '',
            (string) $nominal
        );

        return $nominal !== ''
            ? (float) $nominal
            : 0;
    }

    // =====================================
    // FORMAT TANGGAL
    // =====================================

    private function formatTanggal($tanggal)
    {
        if ($tanggal === null || trim((string) $tanggal) === '') {
            return null;
        }

        try {

            // Format tanggal serial Excel
            if (is_numeric($tanggal)) {
                return Date::excelToDateTimeObject(
                    (float) $tanggal
                )->format('Y-m-d');
            }

            $tanggal = trim((string) $tanggal);

            foreach (['d/m/Y', 'd-m-Y', 'Y-m-d'] as $format) {

                try {
                    $hasil = Carbon::createFromFormat(
                        '!' . $format,
                        $tanggal
                    );

                    if ($hasil) {
                        return $hasil->format('Y-m-d');
                    }

                } catch (\Throwable $e) {
                    continue;
                }
            }

            return Carbon::parse($tanggal)->format('Y-m-d');

        } catch (\Throwable $e) {
            return null;
        }
    }
}

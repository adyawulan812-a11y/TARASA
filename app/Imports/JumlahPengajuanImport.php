<?php

namespace App\Imports;

use App\Models\Nasabah;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class JumlahPengajuanImport implements ToCollection, WithHeadingRow
{
    public int $berhasil = 0;
    public int $tidakDitemukan = 0;
    public int $kosong = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {

            // Ambil no nasabah
            $noNasabah = trim((string) ($row['no_nasabah'] ?? ''));

            // Ambil jumlah pengajuan
            $jumlah = $row['jumlah_pengajuan'] ?? null;

            // Lewati baris kosong
            if ($noNasabah === '') {
                $this->kosong++;
                continue;
            }

            if ($jumlah === null || $jumlah === '') {
                $this->kosong++;
                continue;
            }

            /*
             * Excel kadang membaca:
             * 001 menjadi 1
             * 002 menjadi 2
             * 026 menjadi 26
             *
             * Kita ubah kembali menjadi 3 digit.
             */
            if (is_numeric($noNasabah)) {
                $noNasabah = str_pad(
                    (string) ((int) $noNasabah),
                    3,
                    '0',
                    STR_PAD_LEFT
                );
            }

            // Bersihkan jumlah pengajuan
            $jumlah = preg_replace('/[^0-9]/', '', (string) $jumlah);

            if ($jumlah === '') {
                $this->kosong++;
                continue;
            }

            /*
             * Cari nasabah berdasarkan no_nasabah.
             *
             * Dicoba dua bentuk:
             * 026
             * 26
             *
             * Jadi aman kalau database kamu menyimpan
             * nomor dengan atau tanpa angka 0 di depan.
             */
            $nasabah = Nasabah::whereIn('no_nasabah', [
                $noNasabah,
                (string) ((int) $noNasabah),
            ])->first();

            if ($nasabah) {

                $nasabah->jumlah_pengajuan = (int) $jumlah;
                $nasabah->save();

                $this->berhasil++;

            } else {

                $this->tidakDitemukan++;
            }
        }
    }
}
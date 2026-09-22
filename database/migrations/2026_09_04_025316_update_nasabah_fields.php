<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nasabah', function (Blueprint $table) {

            // Hapus no_hp jika memang masih ada
            if (Schema::hasColumn('nasabah', 'no_hp')) {
                $table->dropColumn('no_hp');
            }

            // Tambahkan nama ketua jika belum ada
            if (!Schema::hasColumn('nasabah', 'nama_ketua')) {
                $table->string('nama_ketua')->nullable()->after('nama');
            }

            // alamat SUDAH ADA, jadi tidak ditambahkan lagi

            // Tambahkan ahli waris jika belum ada
            if (!Schema::hasColumn('nasabah', 'ahli_waris')) {
                $table->string('ahli_waris')->nullable()->after('alamat');
            }

        });
    }

    public function down(): void
    {
        Schema::table('nasabah', function (Blueprint $table) {

            if (!Schema::hasColumn('nasabah', 'no_hp')) {
                $table->string('no_hp')->nullable();
            }

            if (Schema::hasColumn('nasabah', 'nama_ketua')) {
                $table->dropColumn('nama_ketua');
            }

            if (Schema::hasColumn('nasabah', 'ahli_waris')) {
                $table->dropColumn('ahli_waris');
            }

        });
    }
};
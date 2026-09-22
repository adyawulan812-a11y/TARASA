<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('angsuran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pencairan_id')
                ->constrained('pencairan')
                ->cascadeOnDelete();

            $table->integer('angsuran_ke');

            $table->date('tanggal_jatuh_tempo');

            $table->decimal('pokok', 15, 2);
            $table->decimal('jasa', 15, 2);
            $table->decimal('jumlah_angsuran', 15, 2);

            $table->enum('status', [
                'Belum Bayar',
                'Lunas'
            ])->default('Belum Bayar');

            $table->date('tanggal_bayar')->nullable();

            $table->timestamps();

            $table->unique([
                'pencairan_id',
                'angsuran_ke'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('angsuran');
    }
};
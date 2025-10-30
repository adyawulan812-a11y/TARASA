<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // nama produk
            $table->text('description')->nullable(); // deskripsi produk
            $table->decimal('price', 10, 2); // harga produk
            $table->integer('stock')->default(0); // stok produk
            $table->string('image')->nullable(); // path gambar produk

            // relasi ke tabel kategori
            $table->unsignedBigInteger('categori_id')->nullable();
            $table->foreign('categori_id')
                  ->references('id')
                  ->on('categori')
                  ->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};

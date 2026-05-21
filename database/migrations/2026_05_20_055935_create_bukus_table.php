<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bukus', function (Blueprint $table) {
        $table->id();
        $table->string('judul_buku');
        $table->unsignedBigInteger('kategori_id');
        $table->string('penulis');
        $table->integer('stok'); // Kolom stok buku
        $table->integer('harga');
        $table->timestamps();

        // Hubungan relasi ke tabel kategori
        $table->foreign('kategori_id')->references('id')->on('kategori_bukus')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bukus');
    }
};

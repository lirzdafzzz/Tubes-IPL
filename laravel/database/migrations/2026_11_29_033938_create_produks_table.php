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
        Schema::create('tb_produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->foreignId('id_penjual')
                  ->constrained('penjuals')
                  ->cascadeOnDelete();
            $table->string('nama_produk');
            $table->string('kategori');
            $table->string('ukuran');
            $table->string('warna')->nullable();
            $table->decimal('harga', 12, 2);
            $table->integer('stok');
            $table->text('deskripsi');
            $table->string('gambar')->nullable();
            $table->string('status')->default('active');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamp('moderated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_produk');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('detail_pesanans', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel pesanans
            $table->foreignId('id_pesanan')
                  ->constrained('pesanans')
                  ->cascadeOnDelete();

            // Relasi ke tabel tb_produk
            $table->unsignedBigInteger('id_produk');

            $table->integer('jumlah');
            $table->decimal('harga_satuan', 12, 2);

            $table->timestamps();

            $table->foreign('id_produk')
                  ->references('id_produk')
                  ->on('tb_produk')
                  ->restrictOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('detail_pesanans');
    }
};

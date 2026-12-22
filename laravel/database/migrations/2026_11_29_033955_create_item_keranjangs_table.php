
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('item_keranjangs', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel keranjangs
            $table->foreignId('id_keranjang')
                  ->constrained('keranjangs')
                  ->cascadeOnDelete();

            // Relasi ke tabel produk
            $table->unsignedBigInteger('id_produk');

            $table->integer('jumlah')->default(1);
            $table->decimal('subtotal', 12, 2);

            $table->timestamps();

            $table->foreign('id_produk')
                  ->references('id_produk')
                  ->on('tb_produk')
                  ->cascadeOnDelete();

            // Satu produk hanya memiliki satu baris dalam keranjang yang sama
            $table->unique(['id_keranjang', 'id_produk']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('item_keranjangs');
    }
};

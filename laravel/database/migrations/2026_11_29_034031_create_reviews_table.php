
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_pembeli')
                  ->constrained('pembelis')
                  ->cascadeOnDelete();

            $table->unsignedBigInteger('id_produk');

            $table->string('nama_pengulas');
            $table->integer('rating');
            $table->text('komentar')->nullable();
            $table->dateTime('tanggal_review')->useCurrent();

            $table->timestamps();

            $table->foreign('id_produk')
                  ->references('id_produk')
                  ->on('tb_produk')
                  ->restrictOnDelete();

            $table->unique(['id_pembeli', 'id_produk']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reviews');
    }
};

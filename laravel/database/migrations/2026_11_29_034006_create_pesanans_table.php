
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel pembelis
            $table->foreignId('id_pembeli')
                  ->constrained('pembelis')
                  ->cascadeOnDelete();

            $table->dateTime('tanggal_pesan')->useCurrent();

            $table->string('status_pesanan')->default('menunggu_pembayaran');

            $table->decimal('total_harga', 12, 2)->default(0);

            $table->text('alamat_pengiriman');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pesanans');
    }
};

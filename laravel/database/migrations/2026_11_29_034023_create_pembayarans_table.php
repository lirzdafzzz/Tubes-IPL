
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel pesanans
            $table->foreignId('id_pesanan')
                  ->unique()
                  ->constrained('pesanans')
                  ->cascadeOnDelete();

            $table->string('metode_pembayaran');
            $table->string('status_pembayaran')->default('pending');
            $table->dateTime('tanggal_bayar')->nullable();
            $table->string('bukti_bayar')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembayarans');
    }
};

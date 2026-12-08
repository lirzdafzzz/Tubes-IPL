
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_admin')
                  ->constrained('admins')
                  ->cascadeOnDelete();

            $table->string('periode');
            $table->integer('total_transaksi')->default(0);
            $table->decimal('total_pendapatan', 12, 2)->default(0);
            $table->dateTime('tanggal_generate')->useCurrent();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('laporans');
    }
};

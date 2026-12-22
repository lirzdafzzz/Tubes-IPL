
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('keranjangs', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel pembelis
            $table->foreignId('id_pembeli')
                  ->unique()
                  ->constrained('pembelis')
                  ->cascadeOnDelete();

            $table->dateTime('tanggal_dibuat')->useCurrent();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('keranjangs');
    }
};

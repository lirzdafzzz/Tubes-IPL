
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('penjuals', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users
            $table->foreignId('id_user')
                  ->unique()
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('nama_toko');
            $table->text('deskripsi_toko')->nullable();
            $table->decimal('rating', 3, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('penjuals');
    }
};

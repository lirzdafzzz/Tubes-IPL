
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pembelis', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users
            $table->foreignId('id_user')
                  ->unique()
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat_pengiriman')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembelis');
    }
};


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_user')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('jenis_notifikasi');
            $table->text('isi_pesan');
            $table->boolean('status_baca')->default(false);
            $table->dateTime('tanggal_kirim')->useCurrent();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifikasis');
    }
};

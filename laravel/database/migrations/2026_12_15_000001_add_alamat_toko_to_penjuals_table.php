<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('penjuals', 'alamat_toko')) {
            Schema::table('penjuals', function (Blueprint $table) {
                $table->text('alamat_toko')->nullable()->after('deskripsi_toko');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('penjuals', 'alamat_toko')) {
            Schema::table('penjuals', function (Blueprint $table) {
                $table->dropColumn('alamat_toko');
            });
        }
    }
};

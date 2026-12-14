<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('penjuals', function (Blueprint $table) {
            if (! Schema::hasColumn('penjuals', 'id_user')) {
                $table->unsignedBigInteger('id_user')->nullable()->after('id');
            }
            if (! Schema::hasColumn('penjuals', 'nama_toko')) {
                $table->string('nama_toko')->default('Toko Fashion')->after('id_user');
            }
            if (! Schema::hasColumn('penjuals', 'deskripsi_toko')) {
                $table->text('deskripsi_toko')->nullable()->after('nama_toko');
            }
            if (! Schema::hasColumn('penjuals', 'rating')) {
                $table->decimal('rating', 3, 2)->default(5.00)->after('deskripsi_toko');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('penjuals', function (Blueprint $table) {
            $columns = array_filter(
                ['id_user', 'nama_toko', 'deskripsi_toko', 'rating'],
                fn (string $col) => Schema::hasColumn('penjuals', $col)
            );
            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};

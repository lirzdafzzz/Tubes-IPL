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
        Schema::table('reviews', function (Blueprint $table) {
            if (! Schema::hasColumn('reviews', 'id_produk')) {
                $table->unsignedBigInteger('id_produk')->index()->after('id');
            }
            if (! Schema::hasColumn('reviews', 'id_pembeli')) {
                $table->unsignedBigInteger('id_pembeli')->nullable()->after('id_produk');
            }
            if (! Schema::hasColumn('reviews', 'nama_pengulas')) {
                $table->string('nama_pengulas')->default('Pembeli')->after('id_pembeli');
            }
            if (! Schema::hasColumn('reviews', 'rating')) {
                $table->unsignedTinyInteger('rating')->after('nama_pengulas');
            }
            if (! Schema::hasColumn('reviews', 'komentar')) {
                $table->text('komentar')->after('rating');
            }
            if (! Schema::hasColumn('reviews', 'tanggal_review')) {
                $table->timestamp('tanggal_review')->nullable()->after('komentar');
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
        Schema::table('reviews', function (Blueprint $table) {
            $columns = array_filter(
                ['id_produk', 'id_pembeli', 'nama_pengulas', 'rating', 'komentar', 'tanggal_review'],
                fn (string $col) => Schema::hasColumn('reviews', $col)
            );
            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};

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
        Schema::table('tb_produk', function (Blueprint $table) {
            if (! Schema::hasColumn('tb_produk', 'alasan_penolakan')) {
                $table->text('alasan_penolakan')->nullable()->after('status');
            }
            if (! Schema::hasColumn('tb_produk', 'moderated_at')) {
                $table->timestamp('moderated_at')->nullable()->after('alasan_penolakan');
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
        Schema::table('tb_produk', function (Blueprint $table) {
            $columns = array_filter(
                ['alasan_penolakan', 'moderated_at'],
                fn (string $col) => Schema::hasColumn('tb_produk', $col)
            );

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};

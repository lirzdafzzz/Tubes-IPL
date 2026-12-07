<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['pembeli', 'penjual', 'admin'])->default('pembeli');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->string('foto')->nullable();
        });

        if (Schema::hasTable('penjuals')) {
            DB::table('users')
                ->whereIn('id', DB::table('penjuals')->select('id_user'))
                ->update(['role' => 'penjual']);
        }

        if (Schema::hasTable('admins')) {
            DB::table('users')
                ->whereIn('id', DB::table('admins')->select('id_user'))
                ->update(['role' => 'admin']);
        }
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'status', 'foto']);
        });
    }
};

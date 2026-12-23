<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['pembeli', 'penjual', 'admin'])->default('pembeli');
            });
        }

        if (! Schema::hasColumn('users', 'status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            });
        }

        if (! Schema::hasColumn('users', 'foto')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('foto')->nullable();
            });
        }

        if (Schema::hasTable('penjuals')) {
            $penjualUserCol = Schema::hasColumn('penjuals', 'id_user')
                ? 'id_user'
                : (Schema::hasColumn('penjuals', 'user_id') ? 'user_id' : null);

            if ($penjualUserCol) {
                DB::table('users')
                    ->whereIn('id', DB::table('penjuals')->select($penjualUserCol))
                    ->update(['role' => 'penjual']);
            }
        }

        if (Schema::hasTable('admins')) {
            $adminUserCol = Schema::hasColumn('admins', 'id_user')
                ? 'id_user'
                : (Schema::hasColumn('admins', 'user_id') ? 'user_id' : null);

            if ($adminUserCol) {
                DB::table('users')
                    ->whereIn('id', DB::table('admins')->select($adminUserCol))
                    ->update(['role' => 'admin']);
            }
        }
    }

    public function down()
    {
        // These columns are also defined by the baseline users migration.
    }
};

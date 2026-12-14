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
            DB::table('users')
                ->whereIn('id', DB::table('penjuals')->select('id_user'))
                ->update(['role' => 'penjual']);
        }

        if (Schema::hasTable('admins')) {
            if (Schema::hasColumn('admins', 'user_id')) {
                DB::table('users')
                    ->whereIn('id', DB::table('admins')->select('user_id'))
                    ->update(['role' => 'admin']);
            } elseif (Schema::hasColumn('admins', 'id_user')) {
                DB::table('users')
                    ->whereIn('id', DB::table('admins')->select('id_user'))
                    ->update(['role' => 'admin']);
            }
        }
    }

    public function down()
    {
        // These columns are also defined by the baseline users migration.
    }
};

<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $laporanLama = DB::table('laporans')->get();

        Schema::create('laporans_f6', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->foreignId('id_penjual')->nullable()->constrained('penjuals')->nullOnDelete();
            $table->string('jenis');
            $table->date('periode_awal');
            $table->date('periode_akhir');
            $table->unsignedInteger('total_transaksi')->default(0);
            $table->decimal('total_pendapatan', 14, 2)->default(0);
            $table->string('format')->nullable();
            $table->foreignId('id_admin')->nullable()->constrained('admins')->nullOnDelete();
            $table->string('periode')->nullable();
            $table->dateTime('tanggal_generate')->useCurrent();
            $table->timestamps();
        });

        foreach ($laporanLama as $laporan) {
            $idUser = DB::table('admins')->where('id', $laporan->id_admin)->value('user_id');

            if (!$idUser) {
                throw new RuntimeException("User untuk admin laporan lama {$laporan->id_admin} tidak ditemukan.");
            }

            $tanggalGenerate = Carbon::parse($laporan->tanggal_generate);

            DB::table('laporans_f6')->insert([
                'id' => $laporan->id,
                'id_user' => $idUser,
                'id_penjual' => null,
                'jenis' => 'transaksi',
                'periode_awal' => $tanggalGenerate->toDateString(),
                'periode_akhir' => $tanggalGenerate->toDateString(),
                'total_transaksi' => $laporan->total_transaksi,
                'total_pendapatan' => $laporan->total_pendapatan,
                'format' => null,
                'id_admin' => $laporan->id_admin,
                'periode' => $laporan->periode,
                'tanggal_generate' => $laporan->tanggal_generate,
                'created_at' => $laporan->created_at,
                'updated_at' => $laporan->updated_at,
            ]);
        }

        Schema::drop('laporans');
        Schema::rename('laporans_f6', 'laporans');
    }

    public function down(): void
    {
        if (DB::table('laporans')->whereNull('id_admin')->exists()) {
            throw new RuntimeException('Riwayat laporan penjual tidak dapat dikembalikan ke skema lama.');
        }

        $laporanAdmin = DB::table('laporans')->get();

        Schema::create('laporans_legacy', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_admin')->constrained('admins')->cascadeOnDelete();
            $table->string('periode');
            $table->integer('total_transaksi')->default(0);
            $table->decimal('total_pendapatan', 12, 2)->default(0);
            $table->dateTime('tanggal_generate')->useCurrent();
            $table->timestamps();
        });

        foreach ($laporanAdmin as $laporan) {
            DB::table('laporans_legacy')->insert([
                'id' => $laporan->id,
                'id_admin' => $laporan->id_admin,
                'periode' => $laporan->periode ?: $laporan->periode_awal . ' s/d ' . $laporan->periode_akhir,
                'total_transaksi' => $laporan->total_transaksi,
                'total_pendapatan' => $laporan->total_pendapatan,
                'tanggal_generate' => $laporan->tanggal_generate,
                'created_at' => $laporan->created_at,
                'updated_at' => $laporan->updated_at,
            ]);
        }

        Schema::drop('laporans');
        Schema::rename('laporans_legacy', 'laporans');
    }
};

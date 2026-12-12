<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan atribut warga negara
        Schema::table('detail_pemesanan', function (Blueprint $table) {
            $table->enum('warga_negara', ['WNI', 'WNA'])
                ->nullable()
                ->after('agama');
        });

        // Menambahkan pilihan agama dengan ejaan yang benar
        Schema::table('detail_pemesanan', function (Blueprint $table) {
            $table->enum('agama', [
                'Hindu',
                'Islam',
                'Kristen',
                'Katolik',
                'Buddha',
                'Konghucu',
                'Tidah Memberitahu',
                'Tidak Memberitahu',
            ])->change();
        });

        // Memperbaiki data lama yang menggunakan typo
        DB::table('detail_pemesanan')
            ->where('agama', 'Tidah Memberitahu')
            ->update([
                'agama' => 'Tidak Memberitahu',
            ]);

        // Menghapus pilihan agama yang salah
        Schema::table('detail_pemesanan', function (Blueprint $table) {
            $table->enum('agama', [
                'Hindu',
                'Islam',
                'Kristen',
                'Katolik',
                'Buddha',
                'Konghucu',
                'Tidak Memberitahu',
            ])->change();
        });
    }

    public function down(): void
    {
        // Mengembalikan pilihan agama sebelumnya
        Schema::table('detail_pemesanan', function (Blueprint $table) {
            $table->enum('agama', [
                'Hindu',
                'Islam',
                'Kristen',
                'Katolik',
                'Buddha',
                'Konghucu',
                'Tidak Memberitahu',
                'Tidah Memberitahu',
            ])->change();
        });

        DB::table('detail_pemesanan')
            ->where('agama', 'Tidak Memberitahu')
            ->update([
                'agama' => 'Tidah Memberitahu',
            ]);

        Schema::table('detail_pemesanan', function (Blueprint $table) {
            $table->enum('agama', [
                'Hindu',
                'Islam',
                'Kristen',
                'Katolik',
                'Buddha',
                'Konghucu',
                'Tidah Memberitahu',
            ])->change();

            $table->dropColumn('warga_negara');
        });
    }
};
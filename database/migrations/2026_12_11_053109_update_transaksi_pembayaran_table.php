<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_pembayaran', function (Blueprint $table) {
            $table->dateTime('waktu_transaksi')
                ->nullable()
                ->after('jumlah_bayar');

            $table->dateTime('waktu_bayar')
                ->nullable()
                ->change();

            $table->string('metode', 50)
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_pembayaran', function (Blueprint $table) {
            $table->dropColumn('waktu_transaksi');

            $table->dateTime('waktu_bayar')
                ->nullable(false)
                ->change();

            $table->string('metode', 50)
                ->nullable(false)
                ->change();
        });
    }
};
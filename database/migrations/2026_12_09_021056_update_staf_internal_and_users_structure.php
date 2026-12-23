<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $foreignKeys = [
            'verifikasi_kedatangan' => 'verifikasi_kedatangan_ibfk_2',
            'pemesanan_tiket' => 'pemesanan_tiket_ibfk_2',
            'hari_suci_event' => 'hari_suci_event_ibfk_1',
        ];

        // 1. Lepas foreign key lama yang mengarah ke tabel staf_internal lama
        foreach ($foreignKeys as $tableName => $fkName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'id_staf')) {
                Schema::table($tableName, function (Blueprint $table) use ($fkName) {
                    $table->dropForeign($fkName);
                });
            }
        }

        // 2. Hapus tabel staf_internal lama
        Schema::dropIfExists('staf_internal');

        // 3. Ubah nama tabel users menjadi staf_internal
        if (Schema::hasTable('users')) {
            Schema::rename('users', 'staf_internal');
        }

        // 4. Tambah kolom role di tabel staf_internal baru
        if (Schema::hasTable('staf_internal') && ! Schema::hasColumn('staf_internal', 'role')) {
            Schema::table('staf_internal', function (Blueprint $table) {
                $table->string('role', 30)->after('email'); // contoh: 'petugas' atau 'pengelola'
            });
        }

        // 5. Samakan tipe kolom id_staf (BIGINT UNSIGNED) & pasang ulang foreign key ke staf_internal(id)
        foreach (array_keys($foreignKeys) as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'id_staf')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->unsignedBigInteger('id_staf')->nullable()->change();
                    $table->foreign('id_staf')
                        ->references('id')
                        ->on('staf_internal')
                        ->nullOnDelete();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Opsional: sesuaikan jika perlu rollback
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hari_suci_event', function (Blueprint $table) {

            // Mengatur tampilan informasi kepada wisatawan
            $table->boolean('is_visible')
                ->default(false)
                ->after('deskripsi_event');

        });
    }

    public function down(): void
    {
        Schema::table('hari_suci_event', function (Blueprint $table) {

            $table->dropColumn('is_visible');

        });
    }
};
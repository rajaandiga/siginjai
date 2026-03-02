<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cek apakah kolom sudah ada — kalau belum, tambahkan
        Schema::table('consultations', function (Blueprint $table) {
            if (!Schema::hasColumn('consultations', 'file_name')) {
                $table->string('file_name')->nullable()->after('question');
            }
            if (!Schema::hasColumn('consultations', 'file_url')) {
                $table->string('file_url')->nullable()->after('file_name');
            }
            if (!Schema::hasColumn('consultations', 'file_path')) {
                // file_path: path relatif di storage, dipakai saat hapus file
                $table->string('file_path')->nullable()->after('file_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropColumn(['file_name', 'file_url', 'file_path']);
        });
    }
};
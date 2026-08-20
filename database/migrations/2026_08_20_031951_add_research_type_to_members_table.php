<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Menggunakan enum agar pilihan terukur & rapi
            $table->enum('research_type', [
                'skripsi', 
                'hibah_dosen', 
                'mandiri'
            ])->nullable()->after('position_id')
              ->comment('Kategori penelitian: skripsi, hibah_dosen, atau mandiri');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn('research_type');
        });
    }
};
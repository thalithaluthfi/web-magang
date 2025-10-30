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
        Schema::table('magangs', function (Blueprint $table) {
            // Pastikan kolom opsional bersifat nullable di database
            if (Schema::hasColumn('magangs', 'telepon')) {
                $table->string('telepon')->nullable()->change();
            }
            if (Schema::hasColumn('magangs', 'kampus')) {
                $table->string('kampus')->nullable()->change();
            }
            if (Schema::hasColumn('magangs', 'jurusan')) {
                $table->string('jurusan')->nullable()->change();
            }
            if (Schema::hasColumn('magangs', 'surat_path')) {
                $table->string('surat_path')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('magangs', function (Blueprint $table) {
            // Kembalikan ke non-nullable bila diperlukan
            if (Schema::hasColumn('magangs', 'telepon')) {
                $table->string('telepon')->nullable(false)->change();
            }
            if (Schema::hasColumn('magangs', 'kampus')) {
                $table->string('kampus')->nullable(false)->change();
            }
            if (Schema::hasColumn('magangs', 'jurusan')) {
                $table->string('jurusan')->nullable(false)->change();
            }
            if (Schema::hasColumn('magangs', 'surat_path')) {
                $table->string('surat_path')->nullable(false)->change();
            }
        });
    }
};



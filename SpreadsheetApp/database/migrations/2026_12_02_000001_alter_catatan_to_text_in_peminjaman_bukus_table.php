<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('peminjaman_bukus') && Schema::hasColumn('peminjaman_bukus', 'catatan')) {
            Schema::table('peminjaman_bukus', function (Blueprint $table) {
                $table->text('catatan')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('peminjaman_bukus') && Schema::hasColumn('peminjaman_bukus', 'catatan')) {
            Schema::table('peminjaman_bukus', function (Blueprint $table) {
                $table->string('catatan')->nullable()->change();
            });
        }
    }
};

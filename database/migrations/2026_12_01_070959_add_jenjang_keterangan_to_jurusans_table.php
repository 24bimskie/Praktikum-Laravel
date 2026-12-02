<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->string('jenjang', 20)->default('S1')->after('nama');
            $table->text('keterangan')->nullable()->after('akreditasi');
            $table->string('akreditasi', 20)->change();
        });
    }

    public function down(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->dropColumn(['jenjang', 'keterangan']);
        });
    }
};
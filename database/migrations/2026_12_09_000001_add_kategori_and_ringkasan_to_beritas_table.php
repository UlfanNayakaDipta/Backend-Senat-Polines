<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beritas', function (Blueprint $table): void {
            $table->string('kategori', 100)->nullable()->after('judul');
            $table->text('ringkasan')->nullable()->after('kategori');
        });
    }

    public function down(): void
    {
        Schema::table('beritas', function (Blueprint $table): void {
            $table->dropColumn(['kategori', 'ringkasan']);
        });
    }
};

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
        Schema::table('saranas', function (Blueprint $table) {
            $table->string('id_sarana')->nullable()->unique()->after('id');
            $table->string('gambar')->nullable()->after('kategori');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('saranas', function (Blueprint $table) {
            $table->dropUnique(['id_sarana']);
            $table->dropColumn(['id_sarana', 'gambar']);
        });
    }
};

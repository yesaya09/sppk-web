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
        Schema::table('varietas_padis', function (Blueprint $table) {
            $table->string('produktivitas')->nullable();
            $table->string('umur_panen')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('varietas_padis', function (Blueprint $table) {
            $table->dropColumn(['produktivitas', 'umur_panen']);
        });
    }
};

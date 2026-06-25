<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekomendasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hasil_perhitungan_id')->constrained('hasil_perhitungans')->onDelete('cascade');
            $table->foreignId('varietas_padi_id')->constrained('varietas_padis')->onDelete('cascade');
            $table->float('nilai_optimasi');
            $table->integer('ranking');
            $table->text('alasan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekomendasis');
    }
};

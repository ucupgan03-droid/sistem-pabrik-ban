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
        Schema::create('bans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ban')->unique(); // Contoh: BN-001
            $table->string('merek');              // IRC, FDR, Swallow
            $table->string('tipe_ban');           // Tubeless, Tube Type
            $table->string('ukuran');             // 80/90-14
            $table->integer('stok');
            $table->decimal('harga', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bans');
    }
};
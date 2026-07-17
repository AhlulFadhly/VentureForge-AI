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
    Schema::create('venture_modules', function (Blueprint $table) {
        $table->id();
        // Relasi ke tabel ventures
        $table->foreignId('venture_id')->constrained()->cascadeOnDelete();
        
        $table->string('module_type'); // swot, bmc, roadmap, dll
        $table->json('content'); // Menyimpan struktur JSON dari AI
        $table->text('scratchpad')->nullable(); // Catatan ketikan pengguna
        $table->integer('version')->default(1);
        $table->boolean('is_latest')->default(true);
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venture_modules');
    }
};

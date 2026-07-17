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
    Schema::create('activity_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        
        // Nullable, karena kadang aktivitas tidak terikat ke startup (misal: "User login")
        $table->foreignId('venture_id')->nullable()->constrained()->cascadeOnDelete();
        
        $table->string('action_type'); // contoh: 'created_swot', 'exported_pdf'
        $table->string('description'); // contoh: 'EcoTrack AI: Generated SWOT Analysis'
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};

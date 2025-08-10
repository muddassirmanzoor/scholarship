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
        Schema::create('application_award_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('award_id')->constrained('application_awards')->onDelete('cascade');
            $table->foreignId('cost_category_id')->constrained()->onDelete('cascade');
            $table->decimal('committed_amount', 15, 2);
            $table->timestamps();
            
            $table->unique(['award_id', 'cost_category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_award_allocations');
    }
};

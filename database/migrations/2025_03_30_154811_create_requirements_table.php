<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {


        Schema::create('requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Reference users table
            $table->morphs('requirementable'); // Creates `requirementable_id` and `requirementable_type` (e.g., Clause or Metric)
            $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');
            $table->unique(['user_id', 'requirementable_type', 'requirementable_id'], 'user_requirement_unique'); // unique field so ONLY one combination of (for example) requirement and its clause CAN be created
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requirements');
    }
};

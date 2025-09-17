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

        Schema::create('yacht_specs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Reference users table
            $table->foreignId('yacht_id')->constrained()->onDelete('cascade'); // Reference yachts table
            $table->morphs('specificationable'); // Creates `specificationable_type' and`specification_id`
            $table->foreignId('status_id')->constrained('catalog_statuses')->onDelete('cascade');
            $table->unique(['user_id', 'specificationable_type', 'specificationable_id'], 'user_specification_unique'); // unique field so ONLY one combination of (for example) requirement and its clause CAN be created

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yacht_specs');
    }
};

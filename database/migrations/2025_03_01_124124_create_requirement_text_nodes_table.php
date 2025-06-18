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
        Schema::create('requirement_text_nodes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requirement_source_id')->constrained('requirement_sources')->onDelete('cascade');

            $table->foreignId('parent_id')->nullable()->constrained('requirement_text_nodes')->onDelete('cascade');

            $table->text('node');
            $table->integer('sort_order')->default(0);

            $table->timestamps();

            // Enforce one text per reg per clause per language
            $table->unique(['requirement_source_id', 'node']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requirement_text_nodes');
    }
};
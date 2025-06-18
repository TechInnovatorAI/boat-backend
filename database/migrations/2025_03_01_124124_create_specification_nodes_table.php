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
        Schema::create('specification_nodes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('specification_source_id')->constrained('specification_sources')->onDelete('cascade');
            // $table->foreignId('language_id')->constrained()->onDelete('cascade');

            // $table->foreignId('source_id')->nullable()->constrained('requirement_texts')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('specification_nodes')->onDelete('cascade');

            $table->text('node');
            $table->integer('sort_order')->default(0);

            // $table->text('text');

            $table->timestamps();

            // Enforce one text per reg per clause per language
            $table->unique(['specification_source_id', 'node']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('specification_nodes');
    }
};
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
        Schema::create('requirement_texts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('node_id')->constrained('requirement_text_nodes')->onDelete('cascade');
            $table->foreignId('language_id')->constrained()->onDelete('cascade');

            $table->foreignId('source_id')->nullable()->constrained('requirement_texts')->onDelete('cascade');

            // $table->foreignId('parent_id')->nullable()->constrained('requirement_texts')->onDelete('cascade');
            // $table->integer('sort_order')->default(0);
            // $table->text('node');

            $table->text('text');

            $table->timestamps();

            // Enforce one text per reg per clause per language
            $table->unique(['node_id', 'language_id', 'source_id']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requirement_texts');
    }
};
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
        Schema::create('spc_texts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('spc_node_id')->constrained('spc_nodes')->onDelete('cascade');
            $table->foreignId('language_id')->constrained()->onDelete('cascade');
            $table->string('identifier')->nullable(); // <-- NEW FIELD: e.g. "Art." / "Article" / "Artikel"
            $table->text('text');
            $table->boolean('is_translation')->default(false)->nullable();

            $table->timestamps();

            // Enforce one text per reg per clause per language
            $table->unique(['spc_node_id', 'language_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spc_texts');
    }
};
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
        Schema::create('regulation_clauses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('document_node_id')->constrained('document_nodes')->onDelete('cascade');
            $table->foreignId('regulation_id')->constrained('regulations')->onDelete('cascade');
            $table->foreignId('language_id')->constrained();

            $table->text('text');

            $table->timestamps();

            // Enforce one text per reg per clause per language
            $table->unique(['document_node_id', 'regulation_id', 'language_id']);


        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regulation_clauses');
    }
};
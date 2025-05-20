<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('document_nodes', function (Blueprint $table) {
            $table->id();

            $table->morphs('documentable'); // e.g., 'Regulation', 'Checklist', etc.
            $table->string('node_type'); // e.g., 'chapter', 'section', 'clause'
            $table->string('label')->nullable(); // e.g., "1.2", "Article 3"
            $table->string('title')->nullable(); // e.g., "Requirements for Lifesaving Equipment"

            $table->unsignedBigInteger('parent_id')->nullable(); // for hierarchy
            $table->foreign('parent_id')->references('id')->on('document_nodes')->onDelete('cascade');

            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_nodes');
    }
};

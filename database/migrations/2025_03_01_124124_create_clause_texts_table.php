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
        Schema::create('clause_texts', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('clause_id')->constrained()->onDelete('cascade');
            $table->foreignId('language_id')->constrained();
            $table->text('text');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clause_texts');
    }
};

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
        Schema::create('catalog_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();          // e.g. 'draft','in_progress','done','canceled','pending','pass','fail','na'
            $table->string('name');                    // Human label
            $table->string('description')->nullable();
            $table->string('category')->nullable();    // e.g. 'event','check_item' (lets you group scopes)
            $table->boolean('is_default')->default(false);
            $table->boolean('is_terminal')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_statuses');
    }
};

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
        Schema::create('yachts', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name', 255)->nullable(); // user defined boat name
            $table->foreignId('model_id')->nullable()->constrained('catalog_models')->onDelete('set null');
            $table->foreignId('item_id')->nullable()->constrained('catalog_items')->onDelete('set null');
            $table->foreignId('type_id')->nullable()->constrained('catalog_types')->onDelete('set null');
            $table->date('build_date')->nullable();
            $table->foreignId('country_id')->nullable()->constrained('countries')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yachts');
    }
};

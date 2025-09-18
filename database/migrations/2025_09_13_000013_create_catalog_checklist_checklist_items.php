<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {


        Schema::create('catalog_checklist_checklist_items', function (Blueprint $table) {
            $table->id();

            $table->string('code')->unique();
            $table->string('label');
            $table->string('description')->nullable();
            $table->boolean('required')->default(false);
            $table->foreignId('checklist_id')->constrained('catalog_checklists')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('catalog_checklist_items')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(1);

            $table->timestamps();

            $table->unique(['checklist_id', 'item_id']);
            $table->index(['checklist_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_checklist_checklist_items');
    }
};





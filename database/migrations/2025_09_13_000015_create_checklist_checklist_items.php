<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {


        Schema::create('checklist_checklist_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('checklist_id')->constrained('checklists')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('checklist_items')->cascadeOnDelete();
            $table->unsignedInteger('sort_order')->default(1);

            $table->timestamps();

            $table->unique(['checklist_id', 'item_id']);
            $table->index(['checklist_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checklist_checklist_items');
    }
};





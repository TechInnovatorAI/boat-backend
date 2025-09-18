<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('catalog_checklist_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('template_id')->constrained('catalog_checklists')->cascadeOnDelete();
            $table->nullableMorphs('targetable');
            // $table->foreignId('spc_node_type_id')->nullable()->constrained('spc_node_types')->nullOnDelete();

            $table->foreignId('catalog_measure_id')
                ->nullable()
                ->constrained('catalog_measures')
                ->nullOnDelete();

            $table->string('label');
            $table->boolean('required')->default(false);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_checklist_items');
    }
};





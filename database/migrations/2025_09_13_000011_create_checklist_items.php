<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('checklist_items', function (Blueprint $table) {
            $table->id();

            $table->string('code')->unique();
            $table->string('label');
            $table->string('description')->nullable();
            $table->boolean('required')->default(false);

            $table->morphs('targetable'); // (YachtSystemNode, Yacht, Crew etc.)

            $table->foreignId('catalog_measure_id')
                ->nullable()
                ->constrained('catalog_measures')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checklist_items');
    }
};





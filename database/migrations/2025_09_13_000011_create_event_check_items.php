<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('event_check_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('checklist_item_id')->nullable()->constrained('checklist_items')->nullOnDelete();
            $table->nullableMorphs('targetable');


            $table->string('label');
            $table->boolean('required')->default(false);
            $table->foreignId('result_status_id')->nullable()->constrained('catalog_statuses')->nullOnDelete();
            $table->text('comment')->nullable();
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['event_id','sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_check_items');
    }
};





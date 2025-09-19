<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('event_effects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('event_check_item_id')
                ->nullable()
                ->constrained('event_check_items')
                ->nullOnDelete();
            $table->foreignId('catalog_measure_id')->constrained('catalog_measures')->cascadeOnDelete();
            $table->enum('op', ['set','add','subtract','reset']);
            $table->decimal('value', 34, 18)->default(0);
            $table->foreignId('value_uom_id')->nullable()->constrained('catalog_uoms')->nullOnDelete();
            $table->decimal('value_base', 34, 18); // precomputed to base for auditing
            $table->decimal('measured_before_base', 34, 18)->nullable();
            $table->decimal('measured_after_base', 34, 18)->nullable();
            $table->text('note')->nullable();

            $table->timestamps();

            $table->index(['catalog_measure_id', 'op']);
            $table->index(['event_check_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_effects');
    }
};





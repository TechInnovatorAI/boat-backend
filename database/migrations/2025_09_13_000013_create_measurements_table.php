<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('measurements', function (Blueprint $table) {
            $table->id();
            $table->morphs('measurable'); // e.g., YachtSystemNode, Yacht
            $table->foreignId('catalog_measure_id')->constrained('catalog_measures')->cascadeOnDelete();
            $table->decimal('value', 34, 18);
            $table->foreignId('uom_id')->nullable()->constrained('catalog_uoms')->nullOnDelete();
            $table->decimal('value_base', 34, 18);
            $table->timestamp('measured_at')->useCurrent();
            $table->foreignId('source_event_id')->nullable()->constrained('yacht_events')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['measurable_type','measurable_id','catalog_measure_id'], 'measurable_measure_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checklist_template_items');
    }
};





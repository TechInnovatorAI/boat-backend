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
        Schema::create('measures', function (Blueprint $table) {
            $table->id();

            // Provenance: the exact node that provided the value
            $table->morphs('sourceable'); // sourceable_type, sourceable_id

            // Which measure (LOA, Displacement, HullThickness, BatteryVoltage, …)
            $table->foreignId('catalog_measure_id')
                   ->constrained()
                   ->restrictOnDelete();

            // normalized to the measure's base_uom (e.g., meters, kg)
            $table->decimal('value_base', 14, 6);

            // optional: what the user entered and in which UoM
            $table->decimal('input_value', 14, 6)->nullable();
            $table->foreignId('input_uom_id')->nullable()->constrained('catalog_uoms')->nullOnDelete();

            $table->timestamps();

          // removed > may have multiple measures over time  $table->unique(['sourceable_type','sourceable_id','catalog_measure_id'], 'measure_per_source_unique');

            // Fast lookups
            $table->index(['sourceable_type','sourceable_id','catalog_measure_id'], 'measures_src_lookup_idx');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('measures');
    }
};

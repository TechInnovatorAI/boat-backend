<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('catalog_uoms', function (Blueprint $table) {
            $table->id();

            // Core identity
            $table->string('name'); // foot, meter, inch, etc.
            $table->string('symbol')->unique(); // e.g. μg/mL, ft, m, in

            // Quantity kind (FK)
            $table->string('uom_quantity_kind_id')
                ->constrained('catalog_uom_quantity_kinds')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // System: FK to helper table (si, imperial, nautical, ...)
            $table->foreignId('system_id')
                ->constrained('catalog_uom_systems')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Conversion factor to base within this quantity/system
            // (Multiply unit_value * to_base_factor = base_value)
            $table->decimal('to_base_factor', 34, 18);

            // Optional notes, e.g., official source of the definition
            $table->string('description', )->nullable();

            // Mark which row is the base unit for a given quantity/system (e.g., meter in SI/length)
            $table->boolean('is_base')->default(false);

            $table->tinyInteger('approval_status')->default(0);
            $table->integer('approved_by')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['symbol']);
            $table->index(['uom_quantity_kind_id']);
            $table->index(['system_id']);

            // Prevent duplicate definitions of the same unit in the same quantity/system
            $table->unique(['symbol', 'uom_quantity_kind_id', 'system_id'], 'uom_symbol_qty_sys_unique');

        });
    }

    public function down()
    {
        Schema::dropIfExists('catalog_uoms');
    }
};
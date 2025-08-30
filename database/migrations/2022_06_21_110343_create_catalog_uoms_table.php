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
            // $table->string('symbol')->unique(); // e.g. μg/mL, ft, m, in
            $table->string('symbol', 32)
                ->charset('utf8mb4')->collation('utf8mb4_bin');

            // Quantity kind (FK)
            $table->foreignId('uom_quantity_kind_id')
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
            $table->decimal('to_base_factor', 34, 18)->nullable();

            // Optional notes, e.g., official source of the definition
            $table->string('description')->nullable();

            // Mark which row is the base unit for a given quantity/system (e.g., meter in SI/length)
            $table->boolean('is_base')->default(false);

            $table->tinyInteger('approval_status')->default(0);
            $table->integer('approved_by')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['symbol']);
            $table->index(['uom_quantity_kind_id']);
            $table->index(['uom_quantity_kind_id', 'is_base'], 'uom_kind_isbase_idx');
            $table->index(['system_id']);

            // Unique symbol per quantity kind (knots 'kn' and KiloNewtons 'kN' do not conflict
            $table->unique(['uom_quantity_kind_id', 'symbol'], 'uom_kind_symbol_unique');

        });
    }

    public function down()
    {
        Schema::dropIfExists('catalog_uoms');
    }
};
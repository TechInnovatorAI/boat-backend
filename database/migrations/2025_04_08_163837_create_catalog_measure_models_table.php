<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('catalog_measure_models', function (Blueprint $table) {
            $table->id();

  //            $table->string('model_type', 191); // e.g. App\Models\Yacht

            $table->nullableMorphs('typable');

            $table->foreignId('catalog_measure_id')
                ->constrained('catalog_measures')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->timestamps();

            // Fast lookups by model class/alias
/*            $table->index('model_type', 'idx_cmm_model_type'); */

            // One assignment per object+measure
            $table->unique(
                ['typable_type', 'typable_id', 'catalog_measure_id'],
                'uniq_cmm_modeltype_measure');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_measure_models');
    }
};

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

            $table->string('symbol', 50)->unique(); // e.g. 'μg/mL'
            $table->enum('quantity_kind', ['area', 'concentration', 'displacement', 'length', 'nautical', 'count', 'speed', 'power', 'other'])->nullable();
            $table->enum('system', ['si', 'imperial', 'nautical', 'metric', 'dimensionless', 'us_customary', 'non_si_metric', 'other']);
            $table->string('description', 255)->nullable();
            $table->tinyInteger('approval_status')->default(0);
            $table->integer('approved_by')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('catalog_uoms');
    }
};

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
        Schema::create('results_master_assay_values', function (Blueprint $table) {
            $table->id();

            $table->integer('result_master_assay_id');
            $table->string('label', 255)->nullable();
            $table->string('value_graph', 255);
            $table->integer('unit_id')->default(0);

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
        Schema::dropIfExists('results_master_assay_values');
    }
};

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
        Schema::create('results_master_assay', function (Blueprint $table) {
            $table->id();

            $table->integer('result_id');
            $table->integer('master_assay_id');
            $table->string('assay_label');
            $table->integer('uom_id');
            $table->integer('column_position')->default(1);
            $table->integer('description_id')->default(0);
            $table->string('value', 255);
            $table->string('text_color', 255);
            $table->string('background_color', 255);
            $table->string('background_color_second', 255)->nullable();
            $table->string('background_color_third', 255)->nullable();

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
        Schema::dropIfExists('results_master_assay');
    }
};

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
        Schema::create('assay_item_template_units', function (Blueprint $table) {
            $table->id();

            $table->integer('assay_item_template_id')->default(0);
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
        Schema::dropIfExists('assay_item_template_units');
    }
};

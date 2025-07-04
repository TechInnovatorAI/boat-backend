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
        Schema::create('assay_item_templates', function (Blueprint $table) {
            $table->id();

            $table->integer('assay_template_id')->default(0);
            $table->string('name', 255)->nullable();
            $table->integer('description_id')->default(0);
            $table->integer('positionNo')->default(0);
            $table->string('text_color', 255)->nullable();
            $table->string('background_color', 255)->nullable();
            $table->string('background_color_second', 255)->nullable();
            $table->string('background_color_third', 255)->nullable();
            $table->integer('image_id')->default(0);
            $table->tinyInteger('visible')->default(1);
            $table->tinyInteger('read_only')->default(0);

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
        Schema::dropIfExists('assay_item_templates');
    }
};

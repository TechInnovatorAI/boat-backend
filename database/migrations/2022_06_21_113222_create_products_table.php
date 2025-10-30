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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->integer('master_product_id');
            $table->string('name', 255);
            $table->string('version', 255);
            $table->integer('brand_id');
            $table->integer('product_category_id');
            $table->string('files', 255)->nullable();
            $table->enum('dataSource', ['api', 'templates'])->default('api');
            $table->tinyInteger('status')->default(1);
            $table->integer('complexity')->default(0);
            $table->integer('quality')->default(0);
            $table->integer('created_by')->default(1);
            $table->tinyInteger('approval_status')->default(0);
            $table->integer('approved_by')->default(0);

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
        Schema::dropIfExists('products');
    }
};

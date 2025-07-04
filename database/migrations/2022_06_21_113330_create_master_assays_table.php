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
        Schema::create('master_assays', function (Blueprint $table) {
            $table->id();

            $table->string('name', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('unit', 255)->nullable();
            $table->integer('product_category_id')->default(0);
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
        Schema::dropIfExists('master_assays');
    }
};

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
        Schema::create('brands', function (Blueprint $table) {
            $table->id();

            $table->string('name', 255);
            $table->string('description', 255);
            $table->tinyInteger('status')->default(1);
            $table->string('url', 255)->nullable();
            $table->integer('company_id');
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
        Schema::dropIfExists('brands');
    }
};

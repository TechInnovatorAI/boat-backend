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
        Schema::create('diagnoses_illness', function (Blueprint $table) {
            $table->id();

            $table->string('name', 255);
            $table->string('icd_code', 255)->nullable();
            $table->string('icd10_code', 255)->nullable();
            $table->enum('type', ['condition', 'symptom'])->default('condition');
            $table->integer('status')->default(0);
            $table->integer('created_by')->default(1);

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
        Schema::dropIfExists('diagnoses_illness');
    }
};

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
        Schema::create('catalog_companies', function (Blueprint $table) {
            $table->id();

            $table->string('name', 255);
            $table->string('description', 510)->nullable();
            $table->string('sector', 255);
            $table->string('type', 255);
            $table->string('website', 255)->nullable();
            $table->string('address', 255)->nullable();
            $table->foreignId('address_id')->nullable()->constrained('catalog_addresses');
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
        Schema::dropIfExists('companies');
    }
};

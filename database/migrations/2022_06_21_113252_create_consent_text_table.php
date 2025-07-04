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
        Schema::create('consent_text', function (Blueprint $table) {
            $table->id();

            $table->enum('type', ['terms', 'privacy', 'marketing']);
            $table->longText('text');
            $table->string('version', 255);
            $table->integer('language_id');
            $table->integer('approval_status')->default(0);
            $table->integer('approved_by')->default(0);
            $table->tinyInteger('is_released')->default(0);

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
        Schema::dropIfExists('consent_text');
    }
};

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
        Schema::create('catalog_documents', function (Blueprint $table) {
            $table->id();

            $table->string('title', 255);
            $table->string('original_name', 255);

            $table->string('description', 255)->nullable();

            $table->tinyInteger('status')->default(1);

            $table->string('mime_type')->nullable();
            $table->string('s3_path'); // Relative path or full URL
            $table->string('url', 255)->nullable();

            $table->morphs('documentable'); // documentable_id + documentable_type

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
        Schema::dropIfExists('catalog_documents');
    }
};

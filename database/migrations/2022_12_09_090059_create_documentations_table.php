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
  public function up() {
    Schema::create('documentations', function (Blueprint $table) {
      $table->id();

      $table->string('folder', 255)->nullable();
      $table->string('title', 255)->nullable();
      $table->string('branch', 255)->nullable();
      $table->string('tag', 255)->nullable();
      $table->string('sha', 255)->nullable();

      $table->timestamps();
    });
    \DB::statement("ALTER TABLE `documentations` ADD `content` LONGBLOB NULL DEFAULT NULL AFTER `title`;");
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down() {
    Schema::dropIfExists('documentations');
  }
};

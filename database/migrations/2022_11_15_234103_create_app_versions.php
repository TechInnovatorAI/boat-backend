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
		Schema::create('app_versions', function (Blueprint $table) {
			$table->id();

			$table->string('version', 255);
			$table->enum('type', ['iOS', 'Android']);
			$table->text('release_notes', 255)->nullable();
			$table->tinyInteger('default')->default(0);
			$table->dateTime('dateTime')->nullable();

            $table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down() {
		Schema::dropIfExists('app_versions');
	}
};

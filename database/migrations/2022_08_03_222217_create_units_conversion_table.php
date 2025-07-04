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
		Schema::create('units_conversion', function (Blueprint $table) {
			$table->id();

			$table->integer('unit_id_from');
			$table->string('conversion_factor', 255);
			$table->integer('unit_id_to');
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
	public function down() {
		Schema::dropIfExists('units_conversion');
	}
};

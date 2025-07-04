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
		Schema::create('assay_templates', function (Blueprint $table) {
			$table->id();

			$table->integer('product_id')->default(0);
			$table->integer('master_assay_id')->default(0);
			$table->integer('assay_time')->default(0);
			$table->integer('unit_conversion_base')->default(0);
			$table->string('assay_label', 255)->nullable();
			$table->integer('positionNo')->default(0);
			$table->integer('default_uom')->default(0);

            $table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down() {
		Schema::dropIfExists('assay_templates');
	}
};

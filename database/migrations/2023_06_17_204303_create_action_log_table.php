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
		Schema::create('action_log', function (Blueprint $table) {
			$table->id();

			$table->integer('user_id');
			$table->integer('item_id');
			$table->enum('entityType', ['appStatus', 'appVersions', 'company', 'brand', 'productTemplate', 'productCategory', 'unitOfMeasure', 'unitOfMeasureConversion', 'languageText', 'masterAssay', 'diagnosesIllness', 'consent', 'assayTemplate', 'affiliate']);
			$table->enum('actionType', ['add', 'update', 'remove', 'approve', 'unapprove', 'release', 'activate']);
			$table->string('value', 255);
			$table->longText('details');

            $table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down() {
		Schema::dropIfExists('action_log');
	}
};

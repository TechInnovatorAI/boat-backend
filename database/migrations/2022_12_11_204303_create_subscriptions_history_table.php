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
		Schema::create('subscriptions_history', function (Blueprint $table) {
			$table->id();

			$table->integer('user_id');
			$table->integer('type');
			$table->string('user_subscription_id', 255);
			$table->string('transaction_id', 255);
			$table->text('original_transaction_id')->nullable();
			$table->integer('transaction_status');
			$table->string('order_id');
			$table->integer('price');
			$table->string('currency', 255);
			$table->string('transaction_time', 255);
			$table->longText('transaction_response');

            $table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down() {
		Schema::dropIfExists('subscriptions_history');
	}
};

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
        Schema::create('user_subscriptions', function (Blueprint $table) {
            $table->id();

            $table->integer('user_id');
            $table->string('product_id', 255);
            $table->longText('subscription_id')->nullable();
            $table->text('original_transaction_id')->nullable();
            $table->string('device_type', 255);
            $table->integer('auto_renew');
            $table->string('ends_at', 255);
            $table->integer('status');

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
        Schema::dropIfExists('user_subscriptions');
    }
};

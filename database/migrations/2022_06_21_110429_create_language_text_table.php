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
        Schema::create('language_texts', function (Blueprint $table) {
            $table->id();

            $table->integer('language_id')->default(0);
            $table->text('text')->nullable();
            $table->enum('type', ['AssayItemTemplate', 'DiagnosesIllness', 'MasterAssay', 'MasterAssayDescription', 'PasswordRuleMessage']);
            $table->integer('parent_id')->default(0);
            $table->integer('model_id')->default(0);
            $table->tinyInteger('approval_status')->default(0);
            $table->integer('approved_by')->default(0);

            $table->timestamp('deleted_at')->nullable();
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
        Schema::dropIfExists('language_texts');
    }
};

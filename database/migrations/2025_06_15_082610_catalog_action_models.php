<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('catalog_action_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('catalog_action_id')->constrained('catalog_actions')->cascadeOnDelete();
            $table->string('model');                // e.g. App\Models\YachtEventWork
            $table->string('field')->nullable();    // optional
            $table->timestamps();

            $table->unique(['catalog_action_id','model','field'], 'action_model_field_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_action_models');
    }
};





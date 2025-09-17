<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('catalog_status_scopes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('catalog_status_id')->constrained('catalog_statuses')->cascadeOnDelete();
            $table->string('model');                  // e.g. App\Models\YachtEvent, App\Models\YachtEventCheckItem
            $table->string('field')->nullable();      // e.g. 'status', 'result'
            $table->foreignId('catalog_event_kind_id')->nullable()->constrained('catalog_event_kinds')->nullOnDelete();
            $table->boolean('is_allowed')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['catalog_status_id','model','field','catalog_event_kind_id'], 'status_model_field_kind_unique');
        });    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_status_scopes');
    }
};





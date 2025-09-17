<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('yacht_event_check_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')->constrained('yacht_events')->cascadeOnDelete();
            $table->string('label');
            $table->boolean('required')->default(false);
            $table->foreignId('result_status_id')->nullable()->constrained('catalog_statuses')->nullOnDelete();
           // $table->enum('result', ['pending','pass','fail','na'])->default('pending');
            $table->text('comment')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yacht_event_check_items');
    }
};





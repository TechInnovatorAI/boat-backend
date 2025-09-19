<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('event_works', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('event_check_item_id')
                ->nullable()
                ->constrained('event_check_items')
                ->nullOnDelete()
                ->after('event_id');
            $table->foreignId('action_id')->constrained('catalog_actions')->cascadeOnDelete();
            $table->string('description')->nullable();
            $table->boolean('planned')->default(false);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['event_check_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_works');
    }
};





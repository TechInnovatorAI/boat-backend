<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('yacht_events', function (Blueprint $table) {
            $table->id();

            $table->morphs('eventable'); // eventable_type, eventable_id (YachtSystemNode, etc.)
            $table->foreignId('event_kind_id')->nullable()->constrained('catalog_event_kinds')->nullOnDelete();;
            $table->string('title')->nullable();
            $table->foreignId('status_id')->constrained('catalog_statuses');
            $table->foreignId('checklist_id')->nullable()->constrained('checklists')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['event_kind_id','status_id']);
        });    }

    public function down(): void
    {
        Schema::dropIfExists('yacht_events');
    }
};





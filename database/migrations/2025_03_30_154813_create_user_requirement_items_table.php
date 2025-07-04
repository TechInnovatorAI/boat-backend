<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {


        Schema::create('user_requirement_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Reference users table
            $table->foreignId('requirement_source_id')->constrained('requirement_sources')->onDelete('cascade');

            $table->unsignedBigInteger('requirementable_id');
            $table->string('requirementable_type', 100);

            $table->index(['requirementable_type', 'requirementable_id'], 'req_item_reqable_idx');

            $table->boolean('in_scope')->default(false); // allows user to tag as compliant relevant
            $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');

            $table->unique(['user_id', 'requirementable_type', 'requirementable_id'], 'user_requirement_unique');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_requirement_items');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {


        Schema::create('user_req_nodes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Reference users table
            $table->foreignId('req_node_id')->constrained('req_nodes')->onDelete('cascade');

            $table->unsignedBigInteger('requirementable_id');
            $table->string('requirementable_type', 100);

            $table->index(['requirementable_type', 'requirementable_id'], 'req_item_reqable_idx');

            $table->boolean('in_scope')->default(false); // allows user to tag as compliant relevant
            $table->foreignId('status_id')->constrained('catalog_statuses')->onDelete('cascade');

            $table->unique(['user_id', 'requirementable_type', 'requirementable_id'], 'user_requirement_unique');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_req_nodes');
    }
};

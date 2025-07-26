<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('req_nodes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('req_group_id')->constrained('req_groups')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('req_nodes')->onDelete('cascade');
            $table->text('node');
            $table->integer('sort_order')->default(0);
            $table->boolean('can_link')->default(false);

            $table->timestamps();

            // Enforce one text per reg per clause per language
        //    $table->unique(['req_group_id', 'node']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('req_nodes');
    }
};
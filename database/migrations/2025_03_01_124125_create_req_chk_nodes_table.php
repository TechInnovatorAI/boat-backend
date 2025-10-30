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
        Schema::create('req_chk_nodes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('req_node_id')->constrained('req_nodes')->cascadeOnDelete();

            $table->text('text');
            $table->integer('sort_order')->default(0);
//            $table->boolean('can_link')->default(false);

            $table->timestamps();

            $table->index(['req_node_id','sort_order']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('req_chk_nodes');
    }
};

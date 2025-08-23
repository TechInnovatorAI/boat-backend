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
        Schema::create('spc_node_types', function (Blueprint $table) {
            $table->id();

            $table->string('name')->nullable(); // optional additional detail
            $table->string('description')->nullable(); // optional additional detail

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spc_node_types');
    }
};

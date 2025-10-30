<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('spc_node_types', function (Blueprint $table) {
            $table->id();

            $table->foreignId('spc_group_id')->constrained('spc_groups')->onDelete('cascade');
            $table->string('name')->nullable(); // optional additional detail
            $table->string('description')->nullable(); // optional additional detail

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spc_node_types');
    }
};

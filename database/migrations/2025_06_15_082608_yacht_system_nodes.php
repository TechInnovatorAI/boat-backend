<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('yacht_system_nodes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('yacht_id')->constrained();
            $table->foreignId('spc_node_id')->constrained()->index();
            $table->foreignId('parent_id')->nullable()->constrained('yacht_system_nodes')->onDelete('cascade');
            $table->foreignId('catalog_item_id')->nullable()->constrained();

            $table->string('node', 255);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yacht_system_nodes');
    }
};





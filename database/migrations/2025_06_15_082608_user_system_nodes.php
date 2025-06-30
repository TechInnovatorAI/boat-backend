<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('user_system_nodes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');;
            $table->foreignId('yacht_id')->constrained();
            $table->foreignId('specification_domain_id')->constrained()->index();
            $table->foreignId('parent_id')->nullable()->constrained('user_system_nodes')->onDelete('cascade');

            $table->foreignId('catalog_item_id')->nullable()->constrained();

            $table->string('node', 255);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_system_nodes');
    }
};





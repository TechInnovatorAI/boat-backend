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
        Schema::create('req_groups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_id')->nullable()->constrained('req_groups')->onDelete('cascade');
            $table->string('type');
            $table->string('name');
            $table->string('description');
            $table->boolean('can_select');
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('req_groups');
    }
};

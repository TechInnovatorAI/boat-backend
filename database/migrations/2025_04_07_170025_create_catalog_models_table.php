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
        Schema::create('catalog_models', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')->nullable()->constrained('catalog_companies')->onDelete('set null');
            $table->foreignId('make_id')->constrained('catalog_makes')->onDelete('cascade');
            $table->string('name')->nullable(); // optional additional detail
            $table->foreignId('spc_node_type_id')->constrained('spc_node_types')->onDelete('cascade'); // optional additional detail
            $table->boolean('is_custom')->default(false);
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalog_models');
    }
};

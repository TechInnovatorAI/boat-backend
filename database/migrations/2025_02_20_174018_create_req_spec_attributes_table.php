<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('req_spec_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('req_spec_group_id')
                ->constrained('req_spec_groups')
                ->onDelete('cascade');
            $table->foreignId('attribute_id')
                ->constrained('catalog_attributes')
                ->onDelete('cascade');
            $table->morphs('value'); // value_id, value_type
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('req_spec_attributes');
    }
};


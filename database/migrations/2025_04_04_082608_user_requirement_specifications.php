<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('user_requirement_specifications', function (Blueprint $table) {
            $table->unsignedBigInteger('requirementItemable_id');
            $table->string('requirementItemable_type');
            $table->index(['requirementItemable_type', 'requirementItemable_id'], 'reqable_index');

            $table->unsignedBigInteger('specificationItemable_id');
            $table->string('specificationItemable_type');
            $table->index(['specificationItemable_type', 'specificationItemable_id'], 'specable_index');

            $table->timestamps();

            $table->unique(
                ['requirementItemable_id', 'requirementItemable_type', 'specificationItemable_id', 'specificationItemable_type'],
                'unique_req_spec'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_requirement_specifications');
    }
};





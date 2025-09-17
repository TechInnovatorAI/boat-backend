<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('checklists', function (Blueprint $table) {
            $table->id();

            $table->morphs('ownerable'); // ownerable_type, ownerable_id (Yacht, Crew, etc.)
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('catalog_checklist_id')->constrained('catalog_checklists');
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_checklists');
    }
};





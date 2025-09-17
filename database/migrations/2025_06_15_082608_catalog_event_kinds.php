<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('catalog_event_kinds', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();           // e.g. 'checklist', 'maintenance'
            $table->string('name');                     // Human label
            $table->string('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_event_kinds');
    }
};





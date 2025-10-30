<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    
    public function up(): void
    {
        Schema::create('catalog_make_scopes', function (Blueprint $t) {
            $t->id();

            $t->foreignId('catalog_make_id')->constrained('catalog_makes')->cascadeOnDelete();
            $t->string('scope_type'); // 'yacht' | 'spc_node_type' | 'yacht_system_node'
            $t->unsignedBigInteger('scope_id')->nullable(); // null = class-level
            $t->timestamps();
            $t->unique(['catalog_make_id','scope_type','scope_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_make_scopes');
    }

};

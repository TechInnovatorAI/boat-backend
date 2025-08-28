<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('catalog_attribute_options', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // e.g. 'iso_standard'
            $table->string('name');          // 'ISO Standard'
            $table->enum('type', ['string','number','boolean','enum','date','json'])->default('string');
            $table->text('description')->nullable();
            $table->foreignId('uom_id')->nullable()->constrained('catalog_uoms')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_attribute_options');
    }
};

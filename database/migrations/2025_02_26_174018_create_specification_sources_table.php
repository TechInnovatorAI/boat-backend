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
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');

        Schema::create('specification_sources', function (Blueprint $table) {
            $table->id();

            $table->foreignId('specification_category_id')->constrained('specification_categories')->onDelete('cascade');
            $table->foreignId('language_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('country_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('catalog_company_id')->nullable()->constrained()->onDelete('cascade');

            $table->string('reference');
            $table->string('name');
            $table->string('version');
            $table->string('issue_date');
            $table->string('deprecate_date')->nullable()->default(null);
            $table->boolean('current')->default(true);
            $table->text('url');

            $table->timestamps();
        });

        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requirement_sources');
    }
};

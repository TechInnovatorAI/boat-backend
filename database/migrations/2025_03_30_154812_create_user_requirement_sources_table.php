<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('user_requirement_sources', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('requirement_source_id')->constrained('requirement_sources')->onDelete('cascade');
            $table->boolean('in_scope')->default(false); // allows user to tag as compliant relevant
            $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');
            $table->unique(['user_id', 'requirement_source_id'], 'user_requirement_source_unique'); //

            $table->timestamps();

            $table->index('user_id');
            $table->index('requirement_source_id');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_requirement_sources');
    }
};

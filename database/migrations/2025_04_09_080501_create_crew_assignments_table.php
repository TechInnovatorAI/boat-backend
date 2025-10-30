<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('yacht_crew_assignments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('yacht_user_id');
            $table->foreign('yacht_user_id')->references('user_id')->on('yacht_users')->onDelete('cascade');
            $table->foreignId('yacht_crews_id')->constrained('yacht_crews')->onDelete('cascade');
            $table->foreignId('status_id', 255)->nullable(); // application status

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yacht_crew_assignments');
    }
};
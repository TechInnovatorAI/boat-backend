<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('yacht_trips', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->foreignId('yacht_crew_id')->constrained('yacht_crews')->onDelete('cascade');
            $table->foreignId('yacht_id')->constrained('yachts')->onDelete('cascade');
            $table->string('departure_port')->nullable();
            $table->string('destination_port')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yacht_trips');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('user_req_groups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('req_group_id')->constrained('req_groups')->onDelete('cascade');
            $table->boolean('in_scope')->default(false); // allows user to tag as compliant relevant
            $table->foreignId('status_id')->constrained('catalog_statuses')->onDelete('cascade');
            $table->unique(['user_id', 'req_group_id'], 'user_req_group_unique'); //

            $table->timestamps();

            $table->index('user_id');
            $table->index('req_group_id');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_req_groups');
    }
};

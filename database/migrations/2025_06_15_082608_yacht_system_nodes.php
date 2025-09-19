<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('yacht_system_nodes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('yacht_id')->constrained();
            $table->foreignId('spc_group_id')->constrained()->index();
            $table->foreignId('spc_node_type_id')->constrained();
            $table->foreignId('parent_id')->nullable()->constrained('yacht_system_nodes')->onDelete('cascade');
            $table->foreignId('catalog_item_id')->nullable()->constrained();

            $table->foreignId('source_spc_node_id')->nullable()->constrained('spc_nodes', 'id');

            $table->enum('origin', ['template','yacht','custom'])->default('custom');
                                            // template: seeded from spc_nodes
                                            // yacht: duplicated from another yacht’s node
                                            // custom: user-built
            $table->enum('linkage', ['linked','forked'])->nullable()->default('forked');
                                            // linked: stays connected to the template for updates
                                            //forked: snapshot, no sync
            $table->nullableMorphs('source'); // source_type, source_id (SpcNode or YachtSystemNode)

            $table->string('node', 255);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yacht_system_nodes');
    }
};





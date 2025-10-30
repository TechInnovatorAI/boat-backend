<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('catalog_addresses', function (Blueprint $table) {
            $table->id();

            // Polymorphic relationship
            $table->nullableMorphs('addressable'); // e.g. user, company, yacht, etc.

            // Standard fields
            $table->string('label')->nullable(); // e.g. "Home", "Office", "Billing"

            $table->string('line1');             // Required, e.g. "123 Main St"
            $table->string('line2')->nullable(); // Optional, e.g. "Apartment 4B"
            $table->string('city');              // City or locality
            $table->string('state')->nullable(); // State, province, canton
            $table->string('postal_code')->nullable(); // ZIP, postcode
            $table->string('country_code', 2);   // ISO 3166-1 alpha-2, e.g. "US", "CH"

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('catalog_addresses');
    }
};

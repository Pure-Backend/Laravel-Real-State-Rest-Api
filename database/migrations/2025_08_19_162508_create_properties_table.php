<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('full_address');
            $table->string('zip_code');
            $table->string('country');
            $table->string('province_state');
            $table->string('neighborhood');
            $table->string('location');
            $table->decimal('price', 15, 2);
            $table->decimal('unit_price', 15, 2)->nullable();
            $table->string('before_price_label')->nullable();
            $table->string('after_price_label')->nullable();
            $table->string('property_type');
            $table->string('property_status');
            $table->string('property_label')->nullable();
            $table->integer('size_sqft')->nullable();
            $table->integer('land_area_sqft')->nullable();
            $table->string('property_id')->unique()->nullable();
            $table->integer('rooms');
            $table->integer('bedrooms');
            $table->integer('bathrooms');
            $table->integer('garages')->nullable();
            $table->integer('garage_size_sqft')->nullable();
            $table->year('year_built')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};

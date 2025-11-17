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
        Schema::table('properties', function (Blueprint $table) {
            
            $table->string('neighborhood')->change();
            $table->string('location')->change();
            $table->string('property_id')->nullable()->change();
            $table->integer('rooms')->change();
            $table->integer('bedrooms')->change();
            $table->integer('bathrooms')->change();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            //
        });
    }
};

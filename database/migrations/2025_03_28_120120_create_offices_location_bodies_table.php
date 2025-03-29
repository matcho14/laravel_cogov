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
        Schema::create('offices_location_bodies', function (Blueprint $table) {
            $table->id();
            $table->string('office_name_ar');
            $table->string('office_name_en');
            $table->string('address_ar');
            $table->string('address_en');
            $table->string('phone');
            $table->string('email');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offices_location_bodies');
    }
};

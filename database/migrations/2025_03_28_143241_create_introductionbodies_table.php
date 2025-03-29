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
        Schema::create('introductionbodies', function (Blueprint $table) {
            $table->id();
            $table->string('p_head_ar');
            $table->string('p_head_en');
            $table->text('p_body_ar');
            $table->text('p_body_en');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('introductionbodies');
    }
};

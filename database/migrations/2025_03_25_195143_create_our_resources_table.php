<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOurResourcesTable extends Migration
{
    public function up()
    {
        Schema::create('our_resources', function (Blueprint $table) {
            $table->id();
            $table->string('ask_ar');
            $table->string('ask_en');
            $table->text('answer_ar');
            $table->text('answer_en');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('our_resources');
    }
}

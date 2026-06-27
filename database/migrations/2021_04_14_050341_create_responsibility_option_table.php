<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResponsibilityOptionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('responsibility_option', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_responsibility')->unsigned();
            $table->bigInteger('id_option')->unsigned();
            $table->timestamps();
            
            $table->foreign('id_responsibility')->references('id')->on('responsibilities');
            $table->foreign('id_option')->references('id')->on('system_options');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('responsibility_option');
    }
}

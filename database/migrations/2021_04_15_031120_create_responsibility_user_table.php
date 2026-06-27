<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResponsibilityUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('responsibility_user', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_responsibility')->unsigned();
            $table->bigInteger('id_user')->unsigned();
            $table->timestamps();

            $table->foreign('id_responsibility')->references('id')->on('responsibilities');
            $table->foreign('id_user')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('responsibility_user');
    }
}

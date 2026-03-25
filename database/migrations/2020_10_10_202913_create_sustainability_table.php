<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSustainabilityTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sustainability', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            //$table->string('source_name');
            $table->string('benefactor');
            $table->string('comments');
            $table->integer('annual_percentage')->unsigned();
            /* Foreign key ------------------------ */
            $table->integer('id_response')->unsigned();
            $table->integer('id_user')->unsigned();
            $table->integer('id_income_source')->unsigned();
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();

            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_response')->references('id')->on('response');
            $table->foreign('id_user')->references('id')->on('users');
            $table->foreign('id_income_source')->references('id')->on('income_source_catalog');
            /* --------------------------------------------------------------------------- */
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sustainability');
    }
}

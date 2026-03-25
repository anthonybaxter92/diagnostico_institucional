<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSurveyReponseTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('survey_reponse', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->string('weighing');
            $table->string('comment')->nullable();
            /* Foreign key ------------------------ */
            $table->integer('id_response')->unsigned();
            $table->integer('id_user')->unsigned();
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();

            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_response')->references('id')->on('response');
            $table->foreign('id_user')->references('id')->on('users');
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
        Schema::dropIfExists('survey_reponse');
    }
}

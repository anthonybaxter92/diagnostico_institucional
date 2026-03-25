<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateQuestionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('question', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->string('name');
            $table->boolean('status')->default(1);
            /* Foreign key ------------------------ */
            $table->integer('id_area')->unsigned();
            $table->integer('id_subarea')->unsigned();
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();
            
            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_area')->references('id')->on('area_catalog');
            $table->foreign('id_subarea')->references('id')->on('subarea_catalog');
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
        Schema::dropIfExists('question');
    }
}

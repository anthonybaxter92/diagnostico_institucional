<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCouncilTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('council', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->string('full_name');
            $table->date('birthday');
            $table->string('rfc');
            //$table->string('position_name');
            $table->date('begin_date');
            $table->date('end_date');
            /* Foreign key ------------------------ */
            $table->integer('id_user')->unsigned();
            $table->integer('id_position')->unsigned();
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();

            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_user')->references('id')->on('users');
            $table->foreign('id_position')->references('id')->on('position_catalog');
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
        Schema::dropIfExists('council');
    }
}

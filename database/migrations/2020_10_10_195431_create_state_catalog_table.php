<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStateCatalogTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('state_catalog', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->string('name');
            $table->boolean('status')->default(1);
            /* foreign key ------------------------ */
            $table->integer('id_country')->unsigned();
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();

            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_country')->references('id')->on('country_catalog');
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
        Schema::dropIfExists('state_catalog');
    }
}

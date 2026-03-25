<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGeneralDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('general_data', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->string('name');
            $table->string('business_name');
            $table->string('rfc');
            $table->boolean('recent_project')->default(1);
            $table->date('constitution_date');
            $table->date('operation_start');
            $table->string('comments');
            $table->string('street');
            $table->string('number');
            $table->string('suburb');
            $table->string('postal_code');
            $table->string('office_phone');
            $table->string('website')->nullable();
            $table->string('email');
            $table->string('contact_name');
            $table->string('contact_phone');
            $table->string('contact_email');
            //$table->string('clasification_name');
            //$table->string('state_name');
            //$table->string('property_name');
            /* Foreign key ------------------------ */
            $table->integer('id_user')->unsigned();
            $table->integer('id_clasification')->unsigned();
            $table->integer('id_property_type')->unsigned();
            $table->integer('id_city')->unsigned();
            $table->integer('id_state')->unsigned();
            $table->integer('id_country')->unsigned();
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();

            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_user')->references('id')->on('users');
            $table->foreign('id_clasification')->references('id')->on('clasification_catalog');
            $table->foreign('id_property_type')->references('id')->on('property_type_catalog');
            $table->foreign('id_city')->references('id')->on('city_catalog');
            $table->foreign('id_state')->references('id')->on('state_catalog');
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
        Schema::dropIfExists('general_data');
    }
}

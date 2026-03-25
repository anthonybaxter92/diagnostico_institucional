<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserDocTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_doc', function (Blueprint $table) {
            //$table->bigIncrements('id');
            $table->increments('id');
            $table->string('file_name');
            $table->string('doc_name');
            $table->string('comments');
            $table->string('doc_type');
            $table->binary('byte_doc');
            /* Foreign key ------------------------ */
            $table->integer('id_user')->unsigned();
            $table->integer('id_document')->unsigned();
            /* ------------------------------------ */
            $table->timestamps();
            $table->softDeletes();

            /* Relations ----------------------------------------------------------------- */
            $table->foreign('id_user')->references('id')->on('users');
            $table->foreign('id_document')->references('id')->on('document_catalog');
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
        Schema::dropIfExists('user_doc');
    }
}

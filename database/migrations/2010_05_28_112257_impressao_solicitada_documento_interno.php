<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('impressao_solicitada_doc_int', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->unsignedBigInteger('documento_interno_id');
            $table->foreign('documento_interno_id')->references('id')->on('documento_interno');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->integer('impresso')->default(0);
            $table->integer('entregue')->default(0);
            $table->integer('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('impressao_solicitada_documento_interno');
    }
};

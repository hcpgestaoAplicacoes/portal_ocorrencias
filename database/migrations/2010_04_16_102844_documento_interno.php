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
        Schema::create('documento_interno', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->unsignedBigInteger('solicitacao_documento_id');
            $table->foreign('solicitacao_documento_id')->references('id')->on('solicitacao_documento_interno');
            $table->string('documento_interno');
            $table->string('documento_interno_pdf');
            $table->string('versao');
            $table->unsignedBigInteger('elaborador_id');
            $table->foreign('elaborador_id')->references('id')->on('gestor');
            $table->unsignedBigInteger('aprovador_id');
            $table->foreign('aprovador_id')->references('id')->on('gestor');
            $table->string('revisao');
            $table->date('data_emissao');
            $table->date('data_publicacao');
            $table->date('validade');
            $table->integer('status');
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
        Schema::dropIfExists('documento_interno');
    }
};

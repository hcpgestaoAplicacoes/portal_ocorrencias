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
        Schema::create('solicitacao_documento_interno', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('titulo_documento');
            $table->integer('categoria_documento_id');
            $table->string('codigo');
            $table->unsignedBigInteger('elaborador_id');
            $table->foreign('elaborador_id')->references('id')->on('gestor');
            $table->integer('processo_id');
            $table->integer('prazo');
            $table->integer('status')->default(0)->comment('0 = No Fluxo, 1 = Aprovado, 2 = Reprovado, 3 = Elaborando, 4 = Avaliação Qualidade');
            $table->integer('publicado');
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
        Schema::dropIfExists('solicitacao_documento_interno');
    }
};

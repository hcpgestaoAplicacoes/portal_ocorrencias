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
        Schema::create('validacao_acompanhamento_mensal', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->integer('ocorrencia_id');
            $table->integer('gestor_id');
            $table->string('justificativa');
            $table->string('evidencias')->nullable();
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
        Schema::dropIfExists('validacao_acompanhamento_mensal');
    }
};

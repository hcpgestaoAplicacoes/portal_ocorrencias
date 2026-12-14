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
        Schema::create('complemento_protocolo_londres', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->integer('ocorrencia_id');
            $table->integer('matriz_tolerabilidade');
            $table->date('data_verificacao');
            $table->integer('acao_proposta_implantada');
            $table->date('novo_prazo_verificacao')->nullable();
            $table->string('conclusao_verificacao');
            $table->string('responsavel_verificacao');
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
        Schema::dropIfExists('complemento_protocolo_londres');
    }
};

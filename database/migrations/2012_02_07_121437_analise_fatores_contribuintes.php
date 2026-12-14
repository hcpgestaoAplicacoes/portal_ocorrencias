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
        Schema::create('analise_fatores_contribuintes', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->integer('ocorrencia_id'); 
            $table->string('justificativa');
            $table->integer('responsavel');
            $table->date('prazo');
            $table->integer('ferramenta_analise');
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
        Schema::dropIfExists('analise_fatores_contribuintes');
    }
};

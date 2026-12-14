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
        Schema::create('cinco_porques', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->integer('ocorrencia_id');
            $table->string('pergunta1');
            $table->string('resposta1');
            $table->string('pergunta2'); 
            $table->string('resposta2');
            $table->string('pergunta3'); 
            $table->string('resposta3');
            $table->string('pergunta4'); 
            $table->string('resposta4');
            $table->string('pergunta5'); 
            $table->string('resposta5');
            $table->integer('causa_raiz');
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
        Schema::dropIfExists('cinco_porques');
    }
};

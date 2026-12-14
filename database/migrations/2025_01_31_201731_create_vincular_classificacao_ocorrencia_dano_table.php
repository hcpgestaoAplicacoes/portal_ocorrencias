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
        Schema::create('vincular_classificacao_ocorrencia_dano', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->string('classificacao_ocorrencia'); 
            $table->string('classificacao_dano');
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
        Schema::dropIfExists('vincular_classificacao_ocorrencia_dano');
    }
};

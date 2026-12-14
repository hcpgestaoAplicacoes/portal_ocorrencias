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
        Schema::create('validacao_ocorrencias', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->integer('ocorrencia_id');
            $table->integer('setor');
            $table->integer('deliberacao_ocorrencia');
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
        Schema::dropIfExists('validacao_ocorrencias');
    }
};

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
        Schema::create('reuniao_evento_adverso', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->integer('ocorrencia_id');
            $table->string('justificativa');
            $table->date('data_reuniao');
            $table->string('local_reuniao');
            $table->string('local_link');
            $table->string('descricao_evento')->nullable();
            $table->string('fatores_contribuintes')->nullable();
            $table->string('ata_descricao')->nullable();
            $table->string('upload')->nullable();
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
        Schema::dropIfExists('reuniao_evento_adverso');
    }
};

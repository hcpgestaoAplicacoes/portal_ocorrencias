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
        Schema::create('categoria_documento', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->string('categoria');
            $table->string('sigla');
            $table->string('elaboracao');
            $table->string('consenso');
            $table->string('aprovacao');
            $table->integer('validade_documentos_categoria');
            $table->string('alterar_validade_documentos');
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
        Schema::dropIfExists('categoria_documento');
    }
};

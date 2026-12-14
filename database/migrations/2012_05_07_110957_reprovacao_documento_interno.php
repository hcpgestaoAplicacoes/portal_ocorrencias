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
        Schema::create('reprovacao_documento_interno', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('justificativa');
            $table->unsignedBigInteger('solicitacao_doc_int_id');
            $table->foreign('solicitacao_doc_int_id')->references('id')->on('solicitacao_documento_interno');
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
        Schema::dropIfExists('reprovacao_documento_interno');
    }
};

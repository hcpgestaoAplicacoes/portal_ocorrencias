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
        Schema::create('documento_interno_fluxo', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->unsignedBigInteger('solicitacao_documento_interno_id');
            $table->foreign('solicitacao_documento_interno_id')->references('id')->on('solicitacao_documento_interno');
            $table->string('documento_interno');
            $table->string('documento_interno_pdf');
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
        Schema::dropIfExists('documento_interno_fluxo');
    }
};

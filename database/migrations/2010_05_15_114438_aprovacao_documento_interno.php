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
        Schema::create('aprovacao_documento_interno', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->integer('solicitacao_documento_id');
            $table->integer('elaborador_id');
            $table->integer('aprovador_id');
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
        Schema::dropIfExists('aprovacao_documento_interno');
    }
};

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
        Schema::create('cinco_w_dois_h', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->integer('ocorrencia_id');
            $table->string('what');
            $table->string('why');
            $table->string('where'); 
            $table->string('when');
            $table->integer('who');
            $table->string('how');
            $table->string('how_much'); 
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
        Schema::dropIfExists('cinco_w_dois_h');
    }
};

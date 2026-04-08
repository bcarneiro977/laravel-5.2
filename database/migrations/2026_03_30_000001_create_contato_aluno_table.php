<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContatoAlunoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contatoAluno', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('codigo');
            $table->string('nome', 100);
            $table->string('email')->nullable();
            $table->unsignedInteger('idUnidade');
            $table->char('isAluno', 1)->default('N');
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
        Schema::dropIfExists('contatoAluno');
    }
}

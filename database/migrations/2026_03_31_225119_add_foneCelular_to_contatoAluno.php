<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFoneCelularToContatoAluno extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contatoAluno', function (Blueprint $table) {
            $table->string('foneCelular', 25)->nullable()->after('nome');
        });
    }

    public function down()
    {
        Schema::table('contatoAluno', function (Blueprint $table) {
            $table->dropColumn('foneCelular');
        });
    }
}

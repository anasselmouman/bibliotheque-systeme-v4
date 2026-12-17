<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUtilisateursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->string('codeUtil')->primary();
            $table->string('cin')->unique();
            $table->string('nom');
            $table->string('prenom');
            $table->string('tel');
            $table->enum('type',['admin','employe','etudiant']);
            $table->string('pass');
            $table->timestamps();
        });
    }    

    public function down()
    {
        Schema::dropIfExists('utilisateurs');
    }
}

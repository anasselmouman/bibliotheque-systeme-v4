<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEtudiantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('etudiants', function (Blueprint $table) {
            $table->string('codeUtil');
            $table->boolean('active')->default(true);
            $table->unsignedBigInteger('id_filier')->nullable();
    
            $table->foreign('codeUtil')
                  ->references('codeUtil')->on('utilisateurs')
                  ->onDelete('cascade');
    
            $table->foreign('id_filier')
                  ->references('id')->on('filiers');
    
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
        Schema::dropIfExists('etudiants');
    }
}

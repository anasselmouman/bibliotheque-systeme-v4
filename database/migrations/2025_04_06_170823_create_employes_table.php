<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employes', function (Blueprint $table) {
            $table->string('codeUtil');
            $table->string('doti')->nullable();
            $table->unsignedBigInteger('id_departement')->nullable();
    
            $table->foreign('codeUtil')
                  ->references('codeUtil')->on('utilisateurs')
                  ->onDelete('cascade');
    
            $table->foreign('id_departement')
                  ->references('id')->on('departements');
                  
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
        Schema::dropIfExists('employes');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->string('codeDoc')->primary();
            $table->string('titre'); 
            $table->string('auteur')->nullable();
            $table->enum('type', ['livre', 'rapport', 'fascicule', 'autre']);
            $table->string('editeur')->default('-');
            $table->string('collection')->default('-');
            $table->unsignedBigInteger('id_domaine');
            $table->unsignedBigInteger('id_theme')->nullable();

            $table->foreign('id_domaine')->references('id')->on('domaines')->onDelete('cascade');

            $table->foreign('id_theme')->references('id')->on('themes')->onDelete('set null');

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
        Schema::dropIfExists('documents');
    }
}

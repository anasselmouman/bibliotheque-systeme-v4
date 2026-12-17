<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateReservesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reserves', function (Blueprint $table) {
            $table->string('codeUtil');
            $table->string('codeDoc');
            $table->date('dateEmp')->default(DB::raw('CURRENT_DATE'));
            $table->enum('etat', ['reserve', 'emprunte', 'rejete', 'retourne']);
            $table->integer('inv')->nullable();
            $table->date('dateRetour')->nullable();

            $table->primary(['codeUtil', 'codeDoc', 'dateEmp']);

            $table->foreign('codeUtil')
                ->references('codeUtil')
                ->on('utilisateurs')
                ->onDelete('cascade');

            $table->foreign('codeDoc')
                ->references('codeDoc')
                ->on('documents')
                ->onDelete('cascade');
                
            $table->foreign('inv')
                ->references('inv')
                ->on('exemplaires')
                ->onDelete('cascade');

            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
        });
    }

    

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reserves');
    }
}

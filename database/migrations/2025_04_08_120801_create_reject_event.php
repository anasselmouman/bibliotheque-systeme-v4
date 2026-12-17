<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateRejectEvent extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // DB::statement("SET GLOBAL event_scheduler = ON");

        DB::unprepared('
        CREATE EVENT IF NOT EXISTS reject_event
        ON SCHEDULE EVERY 1 HOUR
        DO
        UPDATE reserves
            SET etat = "rejete"
            WHERE etat = "reserve"
        AND created_at <= NOW() - INTERVAL 24 HOUR;
    ');
    
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reject_event');
    }
}

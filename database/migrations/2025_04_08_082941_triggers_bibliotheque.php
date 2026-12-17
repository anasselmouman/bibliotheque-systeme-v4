<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class TriggersBibliotheque extends Migration
{
    public function up()
    {
        DB::unprepared("
            CREATE TRIGGER set_exemplaire_unavailable_on_emprunt
            AFTER UPDATE ON reserves
            FOR EACH ROW
            BEGIN
                IF NEW.etat = 'emprunte'
                AND OLD.etat != NEW.etat
                AND NEW.inv IS NOT NULL THEN
                    UPDATE exemplaires
                    SET disponible = 0
                    WHERE inv = NEW.inv;
                END IF;
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER set_exemplaire_available_on_retour_or_rejete
            AFTER UPDATE ON reserves
            FOR EACH ROW
            BEGIN
                IF NEW.etat = 'retourne' 
                AND OLD.etat != NEW.etat
                AND NEW.inv IS NOT NULL THEN
                    UPDATE exemplaires
                    SET disponible = 1
                    WHERE inv = NEW.inv;
                END IF;
            END;
        ");

        DB::unprepared("
            CREATE TRIGGER insert_based_on_type
            AFTER INSERT ON utilisateurs
            FOR EACH ROW
            BEGIN
                IF NEW.type = 'admin' THEN
                    INSERT INTO admins (codeUtil, created_at, updated_at)
                    VALUES (NEW.codeUtil, NOW(), NOW());
                ELSEIF NEW.type = 'etudiant' THEN
                    INSERT INTO etudiants (codeUtil, active, id_filier, created_at, updated_at)
                    VALUES (NEW.codeUtil, true, NULL, NOW(), NOW());
                ELSEIF NEW.type = 'employe' THEN
                    INSERT INTO employes (codeUtil, doti, id_departement, created_at, updated_at)
                    VALUES (NEW.codeUtil, NULL, NULL, NOW(), NOW());
                END IF;
            END
        ");
    }

    public function down()
    {
        DB::unprepared("DROP TRIGGER IF EXISTS set_exemplaire_unavailable_on_emprunt");
        DB::unprepared("DROP TRIGGER IF EXISTS set_exemplaire_available_on_retour_or_rejete");
        DB::unprepared("DROP TRIGGER IF EXISTS insert_based_on_type");
    }
}


<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TablesStatiquesSeeder extends Seeder
{
    public function run()
    {
        DB::table('filiers')->insert([
            ['filier' => 'Informatique'],
            ['filier' => 'Physique-Chimie'],
            ['filier' => 'Sciences'],
            ['filier' => 'Langue Française'],
            ['filier' => 'Langue Arabe'],
        ]);

        DB::table('departements')->insert([
            ['departement' => 'Informatique'],
            ['departement' => 'Sciences Physiques'],
            ['departement' => 'Biologie & Géologie'],
            ['departement' => 'Langues et Communication'],
            ['departement' => 'Didactique Générale'],
        ]);

        DB::table('domaines')->insert([
            ['domaine' => "Sciences de l'éducation"],
            ['domaine' => 'Biologie | Géologie'],
            ['domaine' => 'Langues et communication'],
            ['domaine' => 'Physiques | Chimique'],
            ['domaine' => 'Mathématique | Informatique'],
        ]);
        DB::table('themes')->insert([
            ['theme' => 'Pédagogie', 'id_domaine' => 1],
            ['theme' => "Psychologie de l'éducation", 'id_domaine' => 1],
            ['theme' => 'Programmation Web', 'id_domaine' => 2],
            ['theme' => 'Méthodologie de recherche', 'id_domaine' => 4],
            ['theme' => 'Didactique disciplinaire', 'id_domaine' => 1],
        ]);
    }
}

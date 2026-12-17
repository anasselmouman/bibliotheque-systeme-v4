<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // $this->call(TablesStatiquesSeeder::class);
        // $this->call(UtilisateursTableSeeder::class);
        factory(App\Document::class, 20)->create();

    }
}

<?php


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UtilisateursTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('utilisateurs')->insert([
            [
                'codeUtil' => 'admin1',
                'cin' => 'AA123456',
                'nom' => 'Admin',
                'prenom' => 'Super',
                'tel' => '0600000001',
                'type' => 'admin',
                'pass' => Hash::make('admin'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codeUtil' => 'admin2',
                'cin' => 'AA654321',
                'nom' => 'Admin',
                'prenom' => 'Deux',
                'tel' => '0600000002',
                'type' => 'admin',
                'pass' => Hash::make('admin'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codeUtil' => 'employe',
                'cin' => 'BB111111',
                'nom' => 'User',
                'prenom' => 'Employe1',
                'tel' => '0600000003',
                'type' => 'employe',
                'pass' => Hash::make('employe'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codeUtil' => 'etudiant',
                'cin' => 'CC222222',
                'nom' => 'User',
                'prenom' => 'Etudiant1',
                'tel' => '0600000004',
                'type' => 'etudiant',
                'pass' => Hash::make('etudiant'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'codeUtil' => 'util',
                'cin' => 'BB333333',
                'nom' => 'User',
                'prenom' => 'Employe2',
                'tel' => '0600000005',
                'type' => 'employe',
                'pass' => Hash::make('util'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

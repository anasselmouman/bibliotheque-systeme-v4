<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Document;
use App\Exemplaire;
use App\Model;
use Faker\Generator as Faker;


$factory->define(Document::class, function (Faker $faker) {
    $types = ['livre', 'rapport', 'fascicule', 'autre'];

    return [
        'codeDoc'    => strtoupper($faker->bothify('DOC###??')),
        'titre'      => $faker->sentence(3),
        'auteur'     => $faker->name,
        'type'       => $faker->randomElement($types),
        'editeur'    => $faker->company,
        'collection' => $faker->word,
        'id_domaine' => function () {
            return App\Domaine::inRandomOrder()->first()->id ?? factory(App\Domaine::class)->create()->id;
        },
        'id_theme' => function () {
            return App\Theme::inRandomOrder()->first()->id ?? factory(App\Theme::class)->create()->id;
        },
        'created_at' => now(),
        'updated_at' => now(),
    ];

});
$factory->afterCreating(Document::class, function ($document, $faker) {
    for ($i = 0; $i < 4; $i++) {
        factory(Exemplaire::class)->create([
            'inv' => $faker->unique()->numberBetween(1000, 9999),
        
            'codeDoc' => function () {
                return App\Document::inRandomOrder()->first()->codeDoc 
                       ?? factory(App\Document::class)->create()->codeDoc;
            },
    
            'disponible' => $faker->boolean(80),
            'created_at' => now(),
            'updated_at' => now(),        ]);
    }
});

<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Exemplaire;
use App\Model;
use Faker\Generator as Faker;

$factory->define(Exemplaire::class, function (Faker $faker) {
    return [
        'inv' => $faker->unique()->numberBetween(1000, 9999),
        
        'codeDoc' => function () {
            return App\Document::inRandomOrder()->first()->codeDoc 
                   ?? factory(App\Document::class)->create()->codeDoc;
        },

        'disponible' => $faker->boolean(80),
        'created_at' => now(),
        'updated_at' => now(),
    ];
});

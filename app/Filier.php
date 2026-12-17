<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

namespace App;

use Illuminate\Database\Eloquent\Model;

class Filier extends Model
{
    protected $fillable = ['filier'];

    public function etudiants()
    {
        return $this->hasMany(Etudiant::class, 'id_filier');
    }
}


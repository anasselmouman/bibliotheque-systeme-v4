<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $fillable = ['codeUtil', 'doti', 'id_departement'];
    public $timestamps = true;


    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'codeUtil');
    }

    public function departement()
    {
        return $this->belongsTo(Departement::class, 'id_departement');
    }
}

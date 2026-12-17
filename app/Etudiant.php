<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = ['codeUtil', 'active', 'id_filier'];
    public $timestamps = true;


    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'codeUtil');
    }

    public function filier()
    {
        return $this->belongsTo(Filier::class, 'id_filier');
    }
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    protected $fillable = ['departement'];

    public function employes()
    {
        return $this->hasMany(Employe::class, 'id_departement');
    }
}

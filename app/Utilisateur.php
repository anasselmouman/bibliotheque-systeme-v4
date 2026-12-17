<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Utilisateur extends Authenticatable
{
    protected $table = 'utilisateurs';
    protected $primaryKey = 'codeUtil';
    protected $keyType = 'string';
    public $timestamps = true;


    protected $fillable = ['codeUtil', 'cin', 'nom', 'prenom', 'tel', 'type', 'password', 'remember_token'];
    protected $hidden = ['pass', 'remember_token'];
    public function getAuthPassword()
    {
        return $this->pass;
    }
    public function getRouteKeyName()
    {
        return 'codeUtil';
    }


    public function employe()
    {
        return $this->hasOne(Employe::class, 'codeUtil');
    }

    public function etudiant()
    {
        return $this->hasOne(Etudiant::class, 'codeUtil');
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'codeUtil');
    }

    public function reserves()
    {
        return $this->hasMany(Reserve::class, 'codeUtil');
    }
}

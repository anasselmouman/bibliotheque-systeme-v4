<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = ['codeUtil'];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'codeUtil');
    }
}

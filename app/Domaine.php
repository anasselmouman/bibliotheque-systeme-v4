<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Domaine extends Model
{
    protected $fillable = ['domaine'];

    public function themes()
    {
        return $this->hasMany(Theme::class, 'id_domaine');
    }
    
    public function documents()
    {
        return $this->hasMany(Document::class, 'id_domaine');
    }
}

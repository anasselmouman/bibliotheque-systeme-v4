<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $primaryKey = 'codeDoc';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;


    protected $fillable = [
        'codeDoc',
        'titre',
        'auteur',
        'type',
        'editeur',
        'collection',
        'id_domaine',
        'id_theme',
    ];
    
    public function theme()
    {
        return $this->belongsTo(Theme::class, 'id_theme');
    }

    public function reserves()
    {
        return $this->hasMany(Reserve::class, 'codeDoc');
    }

    public function domaine()
    {
        return $this->belongsTo(Domaine::class, 'id_domaine');
    }
    
    public function exemplaires()
    {
        return $this->hasMany(Exemplaire::class, 'codeDoc', 'codeDoc');
    }

}


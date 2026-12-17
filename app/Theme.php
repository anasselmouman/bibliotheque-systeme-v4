<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    protected $fillable = ['theme', 'id_domaine'];

    public function domaine()
    {
        return $this->belongsTo(Domaine::class, 'id_domaine');
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'id_theme');
    }
}

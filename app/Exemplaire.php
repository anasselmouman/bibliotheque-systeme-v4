<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Exemplaire extends Model
{
    protected $primaryKey = 'inv';
    public $incrementing = false;

    protected $fillable = ['inv', 'codeDoc', 'disponible'];

    public function document()
    {
        return $this->belongsTo(Document::class, 'codeDoc', 'codeDoc');
    }

    public function reserves()
    {
        return $this->hasMany(Reserve::class, 'inv', 'inv');
    }
}

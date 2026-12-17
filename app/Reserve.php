<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Reserve extends Model
{
    public $timestamps = true;
    protected $primaryKey = null;
    public $incrementing = false;
    
    protected $fillable = [
        'codeUtil', 'codeDoc', 'etat', 'dateEmp', 'dateRetour','inv'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'codeUtil');
    }

    public function document()
    {
        return $this->belongsTo(Document::class, 'codeDoc');
    }

    public function exemplaire()
    {
        return $this->belongsTo(Exemplaire::class, 'inv');
    }
}

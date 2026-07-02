<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Affectation extends Model
{
    protected $fillable = [
        'enseignant_id',
        'ecole_classe_id',
        'annee_scolaire',
        'titulaire'
    ];

    // L'enseignant lié
    public function enseignant()
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }

    // La classe liée
    public function classe()
    {
        return $this->belongsTo(EcoleClasse::class, 'ecole_classe_id');
    }
}
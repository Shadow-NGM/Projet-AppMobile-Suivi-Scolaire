<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClasseMatiere extends Model
{
    protected $table = 'classe_matieres';

    protected $fillable = [
        'ecole_classe_id',
        'matiere_id',
        'coefficient',
        'bareme_max',
        'annee_scolaire'
    ];

    // Une liaison vers la classe
    public function classe()
    {
        return $this->belongsTo(EcoleClasse::class, 'ecole_classe_id');
    }

    // Une liaison vers la matière globale
    public function matiere()
    {
        return $this->belongsTo(Matiere::class, 'matiere_id');
    }

    // Une liaison vers les notes de cette matière de classe
    public function notes()
    {
        return $this->hasMany(Note::class, 'classe_matiere_id');
    }
}
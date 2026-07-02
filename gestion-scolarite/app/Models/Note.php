<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Note extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'eleve_id',
        'classe_matiere_id',
        'enseignant_id',
        'trimestre',
        'annee_scolaire',
        'note',
        'appreciation'
    ];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    public function configurationMatiere()
    {
        return $this->belongsTo(ClasseMatiere::class, 'classe_matiere_id');
    }

    /**
     * Alias pour correspondre au code du classement 
     */
    public function classeMatiere()
    {
        return $this->configurationMatiere();
    }

    #Enseignant qui a mis la note
    public function enseignant()
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }
}
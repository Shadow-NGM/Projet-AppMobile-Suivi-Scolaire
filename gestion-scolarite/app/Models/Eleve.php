<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Eleve extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nom', 'prenom', 'date_naissance', 'sexe', 'photo', 
        'adresse', 'parent_nom', 'parent_contact', 
        'statut_scolaire', 'redouble', 'ecole_classe_id'
    ];

    // Un élève appartient à une classe
    public function classe()
    {
        return $this->belongsTo(EcoleClasse::class, 'ecole_classe_id');
    }

    // Un élève a plusieurs notes
    public function notes()
    {
        return $this->hasMany(Note::class, 'eleve_id');
    }

    // Un élève a plusieurs paiements
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'eleve_id');
    }

    public function parents()
    {
        return $this->belongsToMany(User::class, 'parent_eleves', 'eleve_id', 'parent_id')
                    ->withPivot('lien')
                    ->withTimestamps();
    }

    public function absences()
    {
        return $this->hasMany(Absence::class, 'eleve_id');
    }
}
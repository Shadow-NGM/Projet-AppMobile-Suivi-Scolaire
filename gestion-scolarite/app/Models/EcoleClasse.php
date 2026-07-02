<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EcoleClasse extends Model
{
    protected $fillable = ['nom', 'frais_scolarite', 'annee_scolaire'];

    // Une classe a plusieurs élèves
    public function eleves()
    {
        return $this->hasMany(Eleve::class, 'ecole_classe_id');
    }

    // Une classe reçoit plusieurs affectations d'enseignants
    public function affectations()
    {
        return $this->hasMany(Affectation::class, 'ecole_classe_id');
    }

    public function matieresConfigurees()
    {
        return $this->hasMany(ClasseMatiere::class, 'ecole_classe_id');
    }

    // Alias pour la compatibilité sinon optionnel !! ReleveController l'utilise
    public function classeMatieres()
    {
        return $this->matieresConfigurees();
    }

}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Releve extends Model
{
    protected $fillable = ['eleve_id', 'trimestre', 'annee_scolaire', 'moyenne', 'decision'];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }
}
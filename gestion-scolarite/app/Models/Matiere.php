<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $fillable = ['nom'];

    // Permet de savoir dans quelles classes cette matière est configurée
    public function configurations()
    {
        return $this->hasMany(ClasseMatiere::class, 'matiere_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    protected $fillable = ['eleve_id', 'date_absence', 'motif','periode', 'justifie'];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }
}
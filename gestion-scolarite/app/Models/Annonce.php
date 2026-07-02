<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    protected $fillable = ['titre', 'message', 'date_publication','type','ecole_classe_id'];

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'annonce_id');
    }

    public function classe()
    {
        return $this->belongsTo(EcoleClasse::class, 'ecole_classe_id');
    }

}
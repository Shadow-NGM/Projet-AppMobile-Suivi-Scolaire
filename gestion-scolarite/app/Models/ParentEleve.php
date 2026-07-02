<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ParentEleve extends Pivot
{
    protected $table = 'parent_eleves';
    protected $fillable = ['parent_id', 'eleve_id', 'lien'];
}
<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens,HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'prenom',
        'telephone',
        'email',
        'password',
        'role',
        'password_changed',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

        // Un enseignant a plusieurs notes
    public function notes()
    {
        return $this->hasMany(Note::class, 'enseignant_id');
    }

    // Un enseignant a plusieurs affectations de classes
    public function affectations()
    {
        return $this->hasMany(Affectation::class, 'enseignant_id');
    }

    // Relation vers les enfants suivis
    public function enfants()
    {
        return $this->belongsToMany(Eleve::class, 'parent_eleves', 'parent_id', 'eleve_id')
                    ->withPivot('lien')
                    ->withTimestamps();
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    // 
    public function estParent(): bool { return $this->role === 'parent'; }

    public function eleves()
    {
        return $this->belongsToMany(Eleve::class, 'parent_eleves', 'parent_id', 'eleve_id');
    }
}

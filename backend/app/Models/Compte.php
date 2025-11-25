<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Compte extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['email', 'motDePass', 'role', 'personne_id', 'moodle_id'];
    protected $hidden = ['motDePass'];

    public function personne()
    {
        return $this->belongsTo(Personne::class, 'personne_id');
    }

    public function getAuthPassword()
{
    return $this->motDePass;
}

}


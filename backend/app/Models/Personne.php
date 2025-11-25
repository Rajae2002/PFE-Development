<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Personne extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'prenom', 'adresse', 'telephone', 'dateNaissance'
    ];

    public function apprenant()
    {
        return $this->hasOne(Apprenant::class, 'id');
    }

    public function enseignant()
    {
        return $this->hasOne(Enseignant::class, 'id');
    }

    public function personnel()
    {
        return $this->hasOne(Personnel::class, 'id');
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'id');
    }

    public function tuteur()
    {
        return $this->hasOne(Tuteur::class, 'id');
    }

    public function comptes()
    {
        return $this->hasMany(Compte::class, 'personne_id');
    }
}

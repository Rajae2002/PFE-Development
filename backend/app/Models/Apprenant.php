<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Apprenant extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'int';
    protected $fillable = ['id', 'estMineur'];

    public function personne()
    {
        return $this->belongsTo(Personne::class, 'id');
    }
    public function compte()
    {
        return $this->hasOne(\App\Models\Compte::class, 'personne_id', 'id');
    }

    public function tuteurs()
    {
        return $this->belongsToMany(
            Tuteur::class,
            'tuteur_apprenant',
            'apprenant_id',
            'tuteur_id'
        );
    }

    public function abonnements()
    {
        return $this->hasMany(Abonnement::class, 'apprenant_id');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'idApprenant');
    }

    public function certificats()
    {
        return $this->hasMany(Certificat::class, 'apprenant_id');
    }
}

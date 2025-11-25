<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pack extends Model
{
    use HasFactory;

    protected $primaryKey = 'idPack';
    public $timestamps = true;
    protected $fillable = ['titre', 'description', 'prix', 'mode'];

    public function matieres()
    {
        return $this->belongsToMany(
            Matiere::class,
            'pack_matiere',
            'idPack',
            'idMatiere'
        );
    }

    public function abonnements()
    {
        return $this->hasMany(Abonnement::class, 'pack_id');
    }
}
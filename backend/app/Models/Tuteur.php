<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tuteur extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'int';
    protected $fillable = ['id', 'CIN'];

    public function personne()
    {
        return $this->belongsTo(Personne::class, 'id');
    }

    public function apprenants()
    {
        return $this->belongsToMany(
            Apprenant::class,
            'tuteur_apprenant',
            'tuteur_id',
            'apprenant_id'
        );
    }
}

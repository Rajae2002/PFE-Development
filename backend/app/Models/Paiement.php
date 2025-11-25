<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Paiement extends Model
{
    use HasFactory;

    protected $primaryKey = 'idPaiement';
    public $timestamps = true;
    protected $fillable = ['montant', 'datePaiement', 'moyenPaiement', 'status', 'pathRecu'];

    public function abonnements()
    {
        return $this->hasMany(Abonnement::class, 'paiement_id');
    }

    public function apprenant()
{
    return $this->belongsTo(Apprenant::class, 'apprenant_id');
}
}

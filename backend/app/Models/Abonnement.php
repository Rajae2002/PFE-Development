<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Abonnement extends Model
{
    use HasFactory;

    protected $primaryKey = ['apprenant_id', 'pack_id', 'paiement_id'];
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['apprenant_id', 'pack_id', 'paiement_id', 'dateDebut', 'statut', 'dateDernierPaiement'];

    public function apprenant()
    {
        return $this->belongsTo(Apprenant::class, 'apprenant_id');
    }

    public function pack()
    {
        return $this->belongsTo(Pack::class, 'pack_id');
    }

    public function paiement()
    {
        return $this->belongsTo(Paiement::class, 'paiement_id');
    }
}
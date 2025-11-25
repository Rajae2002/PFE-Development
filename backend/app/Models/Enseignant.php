<?php

namespace App\Models;

use Carbon\Traits\Timestamp;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Enseignant extends Model
{
    use HasFactory;

    
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'int';
    protected $fillable = ['id', 'dateRecrute', 'specialiste'];

    public $timestamps = false;

    public function personne()
    {
        return $this->belongsTo(Personne::class, 'id');
    }

    public function cours()
    {
        return $this->hasMany(Cours::class, 'idEnseignant');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'idEnseignant');
    }
}


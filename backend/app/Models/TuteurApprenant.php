<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class TuteurApprenant extends Pivot
{
   
    protected $table = 'tuteur_apprenant';

    
    public $incrementing = false;

 
    protected $guarded = [];

    
    public $timestamps = false;

    
    public function tuteur()
    {
        return $this->belongsTo(Tuteur::class, 'tuteur_id');
    }

    /**
     * Define a relationship to the Apprenant model.
     */
    public function apprenant()
    {
        return $this->belongsTo(Apprenant::class, 'apprenant_id');
    }
}


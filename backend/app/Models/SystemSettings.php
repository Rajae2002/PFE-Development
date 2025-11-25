<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSettings extends Model
{
    protected $table = "system_settings";


    protected $fillable = ['enabled', 'title', 'description'];

    protected $casts = [
        'enabled' => 'boolean',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];
}

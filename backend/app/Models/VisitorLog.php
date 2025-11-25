<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    protected $table = 'visitor_logs';
    protected $fillable = ['ip', 'date'];
    public $timestamps = true;
}

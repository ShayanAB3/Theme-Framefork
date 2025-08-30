<?php

namespace Database\Model;

use Illuminate\Database\Eloquent\Model;

class Migration extends Model
{
    protected $table = 'migrations';
    public $timestamps = false;

    protected $fillable = [
        'migration',
        'batch',
    ];
}
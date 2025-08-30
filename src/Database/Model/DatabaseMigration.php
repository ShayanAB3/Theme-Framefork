<?php

namespace Wordpress\ThemeHeadlessMvc\Database\Model;

use Illuminate\Database\Eloquent\Model;

class DatabaseMigration extends Model{
    protected $table = "database_migrations";
    protected $fillable = [
        'migration',
        'batch'
    ];
}
<?php

namespace Wordpress\ThemeHeadlessMvc\Database;

use Config\Config;
use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Events\Dispatcher;
use Illuminate\Container\Container;

class Database{
    public static function init(){
        $capsule = new Capsule;

        $capsule->addConnection([
            'driver'    => Config::$driver_db,
            'host'      => Config::$host_db,
            'database'  => Config::$name_db,
            'username'  => Config::$user_db,
            'password'  => Config::$pass_db,
            'charset'   => Config::$charset_db,
            'collation' => Config::$collation_db,
            'prefix'    => '',
        ]);

        $capsule->setEventDispatcher(new Dispatcher(new Container));
        $capsule->setAsGlobal();
        $capsule->bootEloquent();
    }
}
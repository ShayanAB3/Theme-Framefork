<?php

namespace Wordpress\ThemeHeadlessMvc\Route\Helper;

use Closure;
use Exception;
use Provider\ExceptionServiceProvider;

class TryCatch{
    public static function run(Closure $callback){
        try{
            return $callback();
        }catch(Exception $e){
            $exceptionServiceProvider = new ExceptionServiceProvider($e);
            return $exceptionServiceProvider->run();
        }
    }
}
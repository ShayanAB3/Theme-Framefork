<?php

namespace Wordpress\ThemeHeadlessMvc\Facade;

use Exception;
use Provider\FacadeServiceProvider;
use Wordpress\ThemeHeadlessMvc\Container\Container;

abstract class Facade{
    public static function getInstance(){
        /** @var FacadeServiceProvider $provider */
        $provider = Container::getInstance()->make(FacadeServiceProvider::class);
        $class = static::class;
        $instance = $provider->bindings[$class];
        if(!isset($instance)){
            throw new Exception("Facade [{$class}] is not registered in FacadeServiceProvider.");
        }
        return Container::getInstance()->make($instance);
    }

    public static function __callStatic($method, $arguments){
        return self::getInstance()->$method(...$arguments);
    }
    public function __call($method, $arguments){
        return self::getInstance()->$method(...$arguments);
    }
}
<?php

namespace Wordpress\ThemeHeadlessMvc\Container;

use ReflectionClass;
use Exception;
use ReflectionFunction;
use ReflectionMethod;
use ReflectionNamedType;

class Container
{
    protected static ?Container $instance = null;

    public array $bindings = [];
    protected array $instances = [];

    public static function setInstance(Container $container){
        static::$instance = $container;
    }

    public static function getInstance(): Container{
        if (!static::$instance) {
            static::$instance = new static();
        }
        return static::$instance;
    }


    public function bind(string $abstract, callable $concrete){
        $this->bindings[$abstract] = $concrete;
    }
    
    public function singleton(string $abstract, callable $concrete) {
        $this->bindings[$abstract] = function($container) use ($concrete, $abstract) {
            if (!isset($this->instances[$abstract])) {
                $this->instances[$abstract] = $concrete($container, $abstract);
            }
            return $this->instances[$abstract];
        };
    }

    public function make(string $abstract)
    {
        if (isset($this->bindings[$abstract])) {
            $concrete = $this->bindings[$abstract];
            return is_callable($concrete) ? $concrete($this,$abstract) : $this->make($concrete);
        }

        foreach (class_implements($abstract) + class_parents($abstract) as $parent) {
            if (isset($this->bindings[$parent])) {
                $concrete = $this->bindings[$parent];
                return is_callable($concrete) ? $concrete($this,$abstract) : $this->make($concrete);
            }
        }

        $reflector = new ReflectionClass($abstract);
        if (! $reflector->isInstantiable()) {
            throw new Exception("Class {$abstract} is not instantiable");
        }

        $constructor = $reflector->getConstructor();
        if (! $constructor) {
            return new $abstract;
        }

        $dependencies = array_map(function ($param) {
            $type = $param->getType();
            if ($type instanceof ReflectionNamedType && ! $type->isBuiltin()) {
                return $this->make($type->getName());
            }
            throw new Exception("Cannot resolve parameter: {$param->getName()}");
        }, $constructor->getParameters());

        return $reflector->newInstanceArgs($dependencies);
    }
    
    public function getReflectorAndArgs(array $callback, array $params = []) : array{
        if (is_array($callback)) {
            $reflector = new ReflectionMethod($callback[0], $callback[1]);
        } else {
            $reflector = new ReflectionFunction($callback);
        }
        $reflectionParameters = $reflector->getParameters();

        $args = [];
        foreach ($reflectionParameters as $param){
            $name = $param->getName();
            $type = $param->getType();

            if (array_key_exists($name, $params)) {
                $args[$name] = $params[$name];
            } elseif ($type instanceof ReflectionNamedType && ! $type->isBuiltin()) {
                $args[$name] = $this->make($type->getName());
            } elseif ($param->isDefaultValueAvailable()) {
                $args[$name] = $param->getDefaultValue();
            }
        }
        return ["reflector" => $reflector,"args" => $args, "callback" => $callback];
    }

    public function call(ReflectionMethod | ReflectionFunction $reflector, array $args, array $callback){
        return $reflector->invokeArgs(is_array($callback) ? $callback[0] : null, $args);
    }
}
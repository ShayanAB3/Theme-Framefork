<?php 
namespace Wordpress\ThemeHeadlessMvc\Route;

use Closure;

class Routes{
    private array $routes = [];

    public function set(string $method,string $path, Closure $callback, array $args = [], string | Closure $permission_callback = '__return_true'){
        $this->routes[] = [
            "path" => $path,
            "args" => [
                'methods' => $method,
                'callback' => $callback,
                'permission_callback' => $permission_callback,
                'args' => $args
            ]
        ];
    }

    public function findRoute(string $path) : array{
        $filtered = array_filter($this->routes, function($route) use ($path){
            return $route["path"] == $path;
        });
        $route = $filtered ? reset($filtered) : null;
        
        $index = array_search($path, array_column($this->routes, 'path'), true);
        return [$route,$index];
    }

    public function updateCallback(int $index, Closure $callback){
        $this->routes[$index]["args"]["callback"] = $callback;
    }

    public function updateArgs(int $index, array $rules){
        $this->routes[$index]["args"]["args"] = $rules;
    }

    public function get() : array{
        return $this->routes;
    }
}
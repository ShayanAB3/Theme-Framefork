<?php

namespace Wordpress\ThemeHeadlessMvc\Route\Traits;

use Wordpress\ThemeHeadlessMvc\Container\Container;
use Wordpress\ThemeHeadlessMvc\Middleware\Middleware;
use Wordpress\ThemeHeadlessMvc\Route\Exception\RouteException;
use Wordpress\ThemeHeadlessMvc\Route\Helper\TryCatch;
use Wordpress\ThemeHeadlessMvc\Validate\FormRequest\FormRequest;

trait RouteMiddleware{
    private function checkCurrentArguments(){
        if(!$this->currentArguments){
            throw new RouteException(500,"Текущий маршрут не определён");
        }
    }
    
    public function middleware(Middleware $middleware){
        $this->checkCurrentArguments();
        [$path, $controller, $action] = $this->currentArguments;
        [$route, $index] = $this->routes->findRoute($path);

        $this->routes->updateCallback($index, function($request) use ($middleware,$controller,$action){
            Container::getInstance()->bind(FormRequest::class, function(Container $container,string $className) use ($request){
                $formRequest = new $className();
                $formRequest->setRequest($request);
                return $formRequest;
            });
            return TryCatch::run(function() use ($middleware,$controller,$action){
                return $middleware->handle(Container::getInstance(),$controller,$action);
            });
        });
    }
}
<?php

namespace Middleware;

use Wordpress\ThemeHeadlessMvc\Auth\Exception\AuthException;
use Wordpress\ThemeHeadlessMvc\Container\Container;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;
use Wordpress\ThemeHeadlessMvc\Facade\Auth;
use Wordpress\ThemeHeadlessMvc\Middleware\Middleware;

class AuthMiddleware extends Middleware{
    public function handle(Container $container,Controller $controller,string $action){
        ["reflector" => $reflector, "args" => $args, "callback" => $callback] = $container->getReflectorAndArgs([$controller, $action]);
        if(!Auth::checkLogin()){
            throw new AuthException(403,"Your session is invalid or you are not logged in");
        }
        return $container->call($reflector, $args, $callback);
    }
}
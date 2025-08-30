<?php

namespace Routes;

use Controller\Contoller\BrandController;
use Controller\Contoller\ModelController;
use Wordpress\ThemeHeadlessMvc\Middleware\Middleware;
use Wordpress\ThemeHeadlessMvc\Route\Route;
use Wordpress\ThemeHeadlessMvc\Route\RegisterRoute;


class ApiRoutes extends RegisterRoute{
    public function register(Route $route) : Route{
        return $route;
    }
}
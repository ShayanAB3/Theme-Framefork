<?php

namespace Routes;

use Controller\Web\BaseController;
use Wordpress\ThemeHeadlessMvc\Route\RegisterRoute;
use Wordpress\ThemeHeadlessMvc\Route\Route;

class WebRoutes extends RegisterRoute{
    public function register(Route $route): Route{
        $route->get("/", new BaseController(),"index");
        $route->get("/user", new BaseController(), "user");
        return $route;
    }
}
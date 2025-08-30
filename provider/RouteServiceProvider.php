<?php

namespace Provider;

use Routes\ApiRoutes;
use Routes\WebRoutes;
use Wordpress\ThemeHeadlessMvc\Route\RegisterRoute;
use Wordpress\ThemeHeadlessMvc\Route\Route;
use Wordpress\ThemeHeadlessMvc\Route\Routes;

class RouteServiceProvider{
    public string $api = "wp/v1";
    public string $web = "web";

    private Routes $routes;
    private Routes $webRoutes;

    private RegisterRoute $route;
    private RegisterRoute $webRoute;

    public function __construct(){
        $this->routes = new Routes();
        $this->webRoutes = new Routes();

        $this->route = new ApiRoutes();
        $this->webRoute = new WebRoutes();
    }

    public function getApiRoutes(): array{
        $route = new Route($this->routes);
        $this->route->register($route);
        return $this->routes->get();
    }

    public function getWebRoutes() : array{
        $route = new Route($this->webRoutes);
        $this->webRoute->register($route);
        return $this->webRoutes->get();
    }
}
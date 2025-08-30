<?php

require __DIR__ . '/vendor/autoload.php';

use Config\Config;
use Dotenv\Dotenv;
use Provider\ActionServiceProvider;
use Provider\ContainerServiceProvider;
use Provider\FilterServiceProvider;
use Provider\RouteServiceProvider;
use Wordpress\ThemeHeadlessMvc\Database\Database;
use Wordpress\ThemeHeadlessMvc\Exception\FunctionsException;

try {
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();

    Config::init();
    Database::init();

    $container_service_provider = new ContainerServiceProvider();
    $container_service_provider->run();

    $action_provider = new ActionServiceProvider();
    $filter_provider = new FilterServiceProvider();
    
    add_action('init', function () {
        $route_provider = new RouteServiceProvider();

        $apiRoutes = $route_provider->getApiRoutes();
        $apiPath = $route_provider->api;

        $webRoutes = $route_provider->getWebRoutes();
        $webPath = $route_provider->web;

        add_action('rest_api_init', function () use ($apiRoutes, $apiPath, $webRoutes, $webPath) {
            foreach ($apiRoutes as $route) {
                register_rest_route($apiPath, $route["path"], $route["args"]);
            }

            foreach ($webRoutes as $route){
                register_rest_route($webPath, $route["path"], $route["args"]);
            }
        });
    });

    $action_provider->run();
    $filter_provider->run();
} catch (Throwable $e) {
    $code = $e?->statusCode ?? 500;
    $functionException = new FunctionsException($code, $e,[
        'Content-Type: application/json; charset=utf-8'
    ]);
    $functionException->run();
    exit;
}

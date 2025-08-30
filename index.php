<?php

require __DIR__ . '/vendor/autoload.php';

use Config\Config;
use Dotenv\Dotenv;
use Wordpress\ThemeHeadlessMvc\Database\Database;
use Provider\ContainerServiceProvider;
use Provider\RouteServiceProvider;
use Wordpress\ThemeHeadlessMvc\Exception\Web\WPDieException;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

Config::init();
Database::init();

$container_service_provider = new ContainerServiceProvider();
$container_service_provider->run();

$current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
$current_url .= "://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];

$path = str_replace(home_url(), '', $current_url);

$route_provider = new RouteServiceProvider();
$webPath = $route_provider->web;

$wp_json_path = "/" . $webPath . $path;
$wp_json_path = str_replace("//", "/",$wp_json_path);

$request = new WP_REST_Request( 'GET', $wp_json_path);
foreach($_GET as $key => $value){
    $request->set_param($key, $value);
}

try{
    $server = rest_get_server();
    $response = $server->dispatch($request);

    if ( is_wp_error( $response ) ) {
        $wpDieException = new WPDieException($response->get_error_message());
        $wpDieException->setArgs([ 'response' => $response->get_error_code() ?: 500 ]);
        throw $wpDieException;
    }

    $data = $response->get_data();
    
    if ( isset($data['status_code']) && $data['status_code'] >= 400 ) {
        $wpDieException = new WPDieException($data['message'] ?? 'Неизвестная ошибка');
        $wpDieException->setArgs([ 'response' => $data['status_code'] ]);
        throw $wpDieException;
    }

    if(isset($data['code']) && $data['code'] == 'rest_missing_callback_param'){
        $wpDieException = new WPDieException($data['message'] ?? 'Неизвестная ошибка');
        $wpDieException->setArgs([ 'data' => $data['data'] ]);
        throw $wpDieException;
    }

    echo $data;
}catch(Throwable $e){
    $wpDieException = new WPDieException($e->getMessage());
    $wpDieException->setArgs([ 'response' => 500 ]);
    $wpDieException->run();
}catch(WPDieException $e){
    $e->run();
}
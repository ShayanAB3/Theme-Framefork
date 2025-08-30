<?php

namespace Wordpress\ThemeHeadlessMvc\Middleware;

use Wordpress\ThemeHeadlessMvc\Container\Container;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;

abstract class Middleware{
    abstract public function handle(Container $container,Controller $controller, string $action);
}
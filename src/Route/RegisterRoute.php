<?php

namespace Wordpress\ThemeHeadlessMvc\Route;

use Wordpress\ThemeHeadlessMvc\Route\Route;

abstract class RegisterRoute{
    public abstract function register(Route $route): Route;
}
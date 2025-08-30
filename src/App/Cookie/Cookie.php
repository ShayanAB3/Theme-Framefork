<?php

namespace Wordpress\ThemeHeadlessMvc\App\Cookie;

abstract class Cookie{
    abstract public function get(string $key);
    abstract public function set(string $key, string $value);
    abstract public function delete(string $key);
}
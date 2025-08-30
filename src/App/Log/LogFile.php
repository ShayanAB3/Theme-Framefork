<?php

namespace Wordpress\ThemeHeadlessMvc\App\Log;

abstract class LogFile{
    abstract public function warning(string $title);
    abstract public function info(string $title);
    abstract public function error(string $title);
    abstract public function success(string $title);
}
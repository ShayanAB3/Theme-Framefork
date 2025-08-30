<?php

namespace Wordpress\ThemeHeadlessMvc\Exception;

use Exception;

abstract class WPResponceException extends Exception{
    public int $statusCode;

    public function __construct(int $statusCode, string $message){
        $this->statusCode = $statusCode;
        $this->message = $message;
    }
    abstract public function response(WPResponceException $e) : array;
}
<?php

namespace Wordpress\ThemeHeadlessMvc\Route\Exception;

use Wordpress\ThemeHeadlessMvc\Exception\WPResponceException;

class RouteException extends WPResponceException{
    public function response(WPResponceException $e): array{
        return [
            "status_code" => $this->statusCode,
            "message" => $this->message
        ];
    }
}
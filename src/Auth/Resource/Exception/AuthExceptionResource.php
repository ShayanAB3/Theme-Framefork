<?php

namespace Wordpress\ThemeHeadlessMvc\Auth\Resource\Exception;

use Wordpress\ThemeHeadlessMvc\Resource\Resource;
use Wordpress\ThemeHeadlessMvc\Exception\WPResponceException;

class AuthExceptionResource extends Resource{
    /**
     * @param WPResponceException $exception
     * 
     * @return array
     */
    public function toArray($exception): array{
        return [
            "status_code" => $exception->statusCode,
            "message" => $exception->getMessage()
        ];
    }
}
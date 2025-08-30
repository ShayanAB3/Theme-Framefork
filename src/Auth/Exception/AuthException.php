<?php

namespace Wordpress\ThemeHeadlessMvc\Auth\Exception;

use Wordpress\ThemeHeadlessMvc\Auth\Resource\Exception\AuthExceptionResource;
use Wordpress\ThemeHeadlessMvc\Exception\WPResponceException;

class AuthException extends WPResponceException{
    public function response(WPResponceException $e): array{
        return AuthExceptionResource::collection($e);
    }
}
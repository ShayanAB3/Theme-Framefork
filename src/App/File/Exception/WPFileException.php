<?php

namespace Wordpress\ThemeHeadlessMvc\App\File\Exception;

use Wordpress\ThemeHeadlessMvc\Exception\WPResponceException;

class WPFileException extends WPResponceException{
    public function response(WPResponceException $e): array{
        return [
            "status_code" => $this->statusCode,
            "message" => $this->message
        ];
    }
}
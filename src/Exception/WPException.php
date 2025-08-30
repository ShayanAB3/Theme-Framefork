<?php

namespace Wordpress\ThemeHeadlessMvc\Exception;

class WPException extends WPResponceException{
    public function response(WPResponceException $e): array{
        return [
            "status_code" => $this->statusCode,
            "message" => $this->message
        ];
    }
}
<?php

namespace Wordpress\ThemeHeadlessMvc\App\Mail\Exception;

use Wordpress\ThemeHeadlessMvc\Exception\WPResponceException;

class MailException extends WPResponceException{
    public function response(WPResponceException $e): array{
        return [
            "status_code" => $this->statusCode,
            "message" => $this->message
        ];
    }
}
<?php

namespace Wordpress\ThemeHeadlessMvc\Exception;

class WithoutPluginException extends WPResponceException{
    public function response(WPResponceException $e): array{
        return [
            "status_code" => $this->code,
            "message" => $this->message
        ];
    }
}
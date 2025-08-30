<?php

namespace Resource\Exception;

use Wordpress\ThemeHeadlessMvc\Resource\Resource;
use Exception;

class ExceptionResource extends Resource{
    /**
     * @param Exception $exception
     * 
     * @return array
     */
    public function toArray($exception): array{
        return [
            "status_code" => 500,
            "file_code" => $exception->getCode(),
            "file" => $exception->getFile(),
            "line" => $exception->getLine(),
            "class" => get_class($exception),
            "message" => $exception->getMessage(),
        ];
    }
}
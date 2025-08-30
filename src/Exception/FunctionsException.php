<?php

namespace Wordpress\ThemeHeadlessMvc\Exception;

use Resource\Exception\ExceptionResource;
use Throwable;

class FunctionsException{
    private int $statusCode;
    private Throwable $e;
    private array $headers;

    public function __construct(int $statusCode,Throwable $e, array $headers){
        $this->statusCode = $statusCode;
        $this->e = $e;
        $this->headers = $headers;
    }

    private function setHeaders(){
        foreach($this->headers as $header){
            header($header);
        }
    }

    private function response() : array{
        return ExceptionResource::collection($this->e);
    }

    public function run(){
        http_response_code($this->statusCode);
        $this->setHeaders();

        echo json_encode($this->response());
    }
}
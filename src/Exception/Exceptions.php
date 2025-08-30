<?php

namespace Wordpress\ThemeHeadlessMvc\Exception;

use Exception;
use Provider\ExceptionServiceProvider;

class Exceptions{
    private $baseExceptionClass = Exception::class;
    private ExceptionServiceProvider $exceptionServiceProvider;

    public function __construct(ExceptionServiceProvider $exceptionServiceProvider){
        $this->exceptionServiceProvider = $exceptionServiceProvider;
    }

    public function handle(Exception $exception){
        if(get_class($exception) == $this->baseExceptionClass){
            $response = $this->exceptionServiceProvider->responseDefaultException($exception);
            return WPRestResponse::response($response,500);
        }

        if($exception instanceof WPResponceException){
            $response = $exception->response($exception);
            return WPRestResponse::response($response,$exception->statusCode);
        }
        $response = $this->exceptionServiceProvider->responseDefaultException($exception);
        return WPRestResponse::response($response,500);
    }
}
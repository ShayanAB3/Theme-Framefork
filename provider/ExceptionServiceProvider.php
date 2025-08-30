<?php

namespace Provider;

use Exception;
use Resource\Exception\ExceptionResource;
use Wordpress\ThemeHeadlessMvc\Exception\Exceptions;

class ExceptionServiceProvider{
    private Exceptions $exceptions;
    private Exception $exception;
    public function __construct(Exception $exception){
        $this->exception = $exception;
        $this->exceptions = new Exceptions($this);
    }

    public function responseDefaultException(Exception $e) : array{
        return ExceptionResource::collection($e);
    }

    public function run(){
       return $this->exceptions->handle($this->exception);
    }
}
<?php

namespace Wordpress\ThemeHeadlessMvc\Validate\FormRequest;

abstract class FormRequest{
    private $request;

    abstract public function rules(): array;

    public function setRequest($request){
        $this->request = $request;
    }

    public function __get(string $name) : mixed{
        return $this->request->get_param($name);
    }

    public function getParams(){
        return $this->request->get_params();
    }

    public function getFile(){
        return $this->request->get_file_params();
    }
}
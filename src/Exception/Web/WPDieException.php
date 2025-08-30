<?php

namespace Wordpress\ThemeHeadlessMvc\Exception\Web;

use Exception;
use Wordpress\ThemeHeadlessMvc\Facade\View;

class WPDieException extends Exception{
    private string $title = 'WordPress › Ошибка';
    private array $args = [];

    public function setTitle(string $title){
        $this->title = $title;
    }
    public function setArgs(array $args){
        $this->args = $args;
    }

    public function run(){
        $htmlTemplate = View::render("template.exception", 
        ["message" => $this->getMessage()]);
        wp_die($htmlTemplate, $this->title, $this->args);
    }
}
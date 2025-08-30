<?php

namespace Wordpress\ThemeHeadlessMvc\App\View;

abstract class View{
    abstract public function render(string $template, array $data) : string;
}
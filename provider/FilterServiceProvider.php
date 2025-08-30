<?php

namespace Provider;

use Wordpress\ThemeHeadlessMvc\Filter\Filters;

class FilterServiceProvider{
    private Filters $filters;

    public function __construct(){
        $this->filters = new Filters([
            //...
        ]);
    }

    public function run(){
        $this->filters->run();
    }
}
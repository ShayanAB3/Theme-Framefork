<?php

namespace Provider;

use Action\WPEnqueueScripts;
use Wordpress\ThemeHeadlessMvc\Action\Actions;

class ActionServiceProvider{
    private Actions $actions;

    public function __construct(){
        $this->actions = new Actions([
            new WPEnqueueScripts()
        ]);
    }

    public function run(){
        $this->actions->run();
    }
}
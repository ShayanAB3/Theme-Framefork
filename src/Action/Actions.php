<?php

namespace Wordpress\ThemeHeadlessMvc\Action;

class Actions{
    /** @var array<Action> */
    private $actions;
    /**
     * @param array<Action> $actions
     */
    public function __construct(array $actions){
        $this->actions = $actions;
    }

    public function run(){
        foreach($this->actions as $action){
            $action->run();
        }
    }
}
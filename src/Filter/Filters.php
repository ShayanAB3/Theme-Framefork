<?php

namespace Wordpress\ThemeHeadlessMvc\Filter;

class Filters{
    /** @var array<Filter> */
    private $filters;
    /**
     * @param array<Filter> $filters
     */
    public function __construct(array $filters){
        $this->filters = $filters;
    }

    public function run(){
        foreach($this->filters as $filter){
            $filter->run();
        }
    }
}
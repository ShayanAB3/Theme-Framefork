<?php

namespace Wordpress\ThemeHeadlessMvc\Database;

abstract class Migration{
    public string $name;

    public function __construct(){
        $this->name = $this->name ?? substr(strrchr(get_class($this), '\\'), 1);
    }

    abstract public function up();
    abstract public function down();

    public function refresh(){
        $this->down();
        $this->up();
    }
}
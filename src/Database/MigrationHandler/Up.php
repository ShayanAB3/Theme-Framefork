<?php

namespace Wordpress\ThemeHeadlessMvc\Database\MigrationHandler;

class Up extends MigrationHandler{
    public static int $batch = 1;
    public function handle(){
        $this->migration->up();
    }
}
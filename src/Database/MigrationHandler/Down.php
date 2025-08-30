<?php

namespace Wordpress\ThemeHeadlessMvc\Database\MigrationHandler;

class Down extends MigrationHandler{
    public static int $batch = 0;
    public function handle(){
        $this->migration->down();
    }
}
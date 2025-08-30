<?php

namespace Provider;

use Database\Migration\CreateTableMigrations;
use Wordpress\ThemeHeadlessMvc\Database\Migrations;

use Wordpress\ThemeHeadlessMvc\Database\Migration;
use Wordpress\ThemeHeadlessMvc\Database\MigrationHandler\MigrationHandler;

class DatabaseMigrationServiceProvider{
    private Migrations $migrations;

    public function __construct(){
        $this->migrations = new Migrations([
            new CreateTableMigrations()
        ]);
    }

    public function find(string $name): Migration | null{
        return $this->migrations->find($name);
    }

    public function run(MigrationHandler $handler){
        $handler->run();
    }

    public function runAll(string $migrationHandlerClass){
        $this->migrations->run($migrationHandlerClass);
    }
}
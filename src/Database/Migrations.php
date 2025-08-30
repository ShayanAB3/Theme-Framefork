<?php

namespace Wordpress\ThemeHeadlessMvc\Database;

use Wordpress\ThemeHeadlessMvc\Container\Container;
use Wordpress\ThemeHeadlessMvc\Database\MigrationHandler\MigrationHandler;
use Wordpress\ThemeHeadlessMvc\Database\Model\DatabaseMigration;
use Wordpress\ThemeHeadlessMvc\Facade\Log;

class Migrations{
    /** @var array<Migration> */
    private $migrations;
    /**
     * @param array<Migration> $value
     */
    public function __construct(array $migrations){
        $this->migrations = $migrations;
    }

    public function find(string $name): Migration | null{
        $filtered = array_filter($this->migrations, function($migration) use ($name){
            return $migration->name == $name;
        });
        return $filtered ? reset($filtered) : null;
    }

    private function getМigrationsByBatch(int $batch) : array{
        // Получаем список названий миграций из базы по batch
        $migrations = DatabaseMigration::query()
            ->where('batch', $batch)
            ->pluck('migration') // получим коллекцию названий
            ->toArray();         // превращаем в массив
        
        // Получаем список названий текущих миграций
        $definedMigrations = array_map(fn($migration) => $migration->name, $this->migrations);
        
        // Возвращаем миграции, которые есть в БД, но отсутствуют в определениях (или наоборот)
        return array_diff($definedMigrations, $migrations);
    }

    public function run(string $migrationHandlerClass){
        /** @var MigrationHandler $migrationHandlerClass */
        $migrations = $this->getМigrationsByBatch($migrationHandlerClass::$batch);

        if(!$migrations){
            return Log::info("No new migrations found");
        }

        foreach($migrations as $migration){
            $migration = $this->find($migration);
            if($migration == null){
                Log::warning("Migration $migration doesn't exists");
                continue;
            }
            $handler = new $migrationHandlerClass($migration);
            $handler->run();
        }
    }
}
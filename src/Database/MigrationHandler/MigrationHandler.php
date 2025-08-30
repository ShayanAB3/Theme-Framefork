<?php

namespace Wordpress\ThemeHeadlessMvc\Database\MigrationHandler;

use Exception;
use Wordpress\ThemeHeadlessMvc\Database\Migration;
use Wordpress\ThemeHeadlessMvc\Database\Model\DatabaseMigration;
use Wordpress\ThemeHeadlessMvc\Facade\Log;

abstract class MigrationHandler{
    protected Migration $migration;
    public static int $batch;
    public function __construct(Migration $migration){
        $this->migration = $migration;
    }
    abstract public function handle();

    public function run(){
        $this->handle();
        DatabaseMigration::updateOrCreate(
            ['migration' => $this->migration->name], // Условия поиска
            [
                'migration' => $this->migration->name,
                'batch' => static::$batch
            ] // Данные для обновления или создания
        );
        $action = static::$batch ? "upped" : "downed";
        $message = "Migration " . $this->migration->name. " has beed " . $action;
        Log::info($message);
    }
}
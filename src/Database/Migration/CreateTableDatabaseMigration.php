<?php

namespace Wordpress\ThemeHeadlessMvc\Database\Migration;

use Illuminate\Database\Capsule\Manager as Table;
use Wordpress\ThemeHeadlessMvc\Database\Migration;

class CreateTableDatabaseMigration extends Migration{
    public function up(){
        Table::schema()->create('database_migrations', function ($table) {
            $table->increments('id');
            $table->string('migration')->unique();
            $table->integer('batch');
            $table->timestamps();
        });
    }

    public function down(){
        Table::schema()->dropIfExists('database_migrations');
    }
}
# Migrations
## Purpose
Migrations are a version control system for your database schema.

**They allow you to:**
- create and modify tables using PHP code instead of raw SQL;  
- keep track of database changes under version control (like source code);  
- synchronize schema across different environments (dev, staging, production).  

## Migration Structure
A migration is a PHP class containing two methods:

```php
<?php

namespace Database\Migration;

use Illuminate\Database\Capsule\Manager as Table;
use Wordpress\ThemeHeadlessMvc\Database\Migration;

class CreateTableMigrations extends Migration {
    public function up() {
        Table::schema()->create('migrations', function ($table) {
            $table->increments('id');
            $table->string('migration')->unique();
            $table->integer('batch');
            $table->timestamps();
        });
    }

    public function down() {
        Table::schema()->dropIfExists('migrations');
    }
}
```

- up() — executed when applying the migration (migrate up), describes table creation/modification.
- down() — executed when rolling back (migrate down), undoes the changes.

Common Blueprint Methods
🔑 Column Types
- $table->id() — auto-increment BIGINT (PK)
- $table->string('name', 255) — string
- $table->text('description') — text
- $table->integer('age') — integer
- $table->boolean('active') — boolean
- $table->decimal('price', 8, 2) — decimal with precision
- $table->timestamps() — adds created_at and updated_at

🔑 Indexes
- $table->primary('id') — primary key
- $table->unique('email') — unique index
- $table->index('name') — regular index

🔑 Foreign Keys
```
$table->foreign('user_id')
      ->references('id')->on('users')
      ->onDelete('cascade');
```

## Migration Management
### Structure
```php
class DatabaseMigrationServiceProvider {
    private Migrations $migrations;

    public function __construct() {
        $this->migrations = new Migrations([
            new CreateTableMigrations()
        ]);
    }

    public function find(string $name): Migration|null;
    public function run(MigrationHandler $handler);
    public function runAll(string $migrationHandlerClass);
}
```
- find($name) — find a migration by name;
- run($handler) — execute a specific migration (up or down);
- runAll($migrationHandlerClass) — execute all migrations at once.

2. CLI Script migrate
Run migrations via console:

```php migrate <action> [migration_name]```
- <action> — up or down (required).
- [migration_name] — optional migration class name (default: "all").

If "all" is specified, all migrations will run.
If a migration class is specified, only that migration will run.

Usage Examples
🔼 Run all migrations
```php migrate up```
🔽 Rollback all migrations
```php migrate down```
🔼 Run a specific migration
```php migrate up CreateTableMigrations```
🔽 Rollback a specific migration
```php migrate down CreateTableMigrations```
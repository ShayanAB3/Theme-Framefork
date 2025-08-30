# Миграции
## Назначение
Миграции — это система версионирования структуры базы данных.

**Они позволяют:**
- создавать и изменять таблицы с помощью PHP-кода вместо SQL;
- хранить изменения БД под контролем версий (как код);
- синхронизировать структуру между разными окружениями (dev, staging, production).

## Структура миграции
Миграция — это PHP-класс, содержащий два метода:
```php
<?php

namespace Database\Migration;

use Illuminate\Database\Capsule\Manager as Table;
use Wordpress\ThemeHeadlessMvc\Database\Migration;

class CreateTableMigrations extends Migration{
    public function up(){
        Table::schema()->create('migrations', function ($table) {
            $table->increments('id');
            $table->string('migration')->unique();
            $table->integer('batch');
            $table->timestamps();
        });
    }

    public function down(){
        Table::schema()->dropIfExists('migrations');
    }
}
```

- up() — выполняется при применении миграции (migrate), описывает создание/изменение таблицы.
- down() — выполняется при откате (rollback), отменяет изменения.

Основные методы Blueprint
🔑 Типы столбцов
- $table->id() — автоинкрементный BIGINT (PK)
- $table->string('name', 255) — строка
- $table->text('description') — текст
- $table->integer('age') — целое число
- $table->boolean('active') — булево
- $table->decimal('price', 8, 2) — число с точкой
- $table->timestamps() — created_at и updated_at

🔑 Индексы
- $table->primary('id') — первичный ключ
- $table->unique('email') — уникальный индекс
- $table->index('name') — обычный индекс

🔑 Внешние ключи
```php
$table->foreign('user_id')
      ->references('id')->on('users')
      ->onDelete('cascade');
```

## Управление миграциями
### Структура
1. Провайдер
```php
class DatabaseMigrationServiceProvider {
    private Migrations $migrations;

    public function __construct() {
        $this->migrations = new Migrations([
            new CreateTableMigrations(),
        ]);
    }

    public function find(string $name): Migration|null;
    public function run(MigrationHandler $handler);
    public function runAll(string $migrationHandlerClass);
}
```

- find($name) — найти миграцию по имени;
- run($handler) — выполнить конкретную миграцию через Up или Down;
- runAll($migrationHandlerClass) — выполнить все миграции разом.

2. CLI-скрипт migrate
Запуск через консоль:

```php migrate <action> [migration_name]```
- <action> — up или down (обязательный параметр);
- [migration_name] — имя миграции (необязательно, по умолчанию "all").

Если указано "all", будут выполнены все миграции.
Если указано имя класса миграции — выполнится только она.

Примеры использования
🔼 Запустить все миграции
```php migrate up```
🔽 Откатить все миграции
```php migrate down```
🔼 Запустить конкретную миграцию
```php migrate up CreateTableMigrations```
🔽 Откатить конкретную миграцию
```php migrate down CreateTableMigrations```
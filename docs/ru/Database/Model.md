# Модель
## Назначение
Модели представляют данные и бизнес-логику приложения.
Каждая модель является обёрткой над таблицей базы данных и предоставляет удобный API для работы с данными через `Eloquent ORM`.

**Модель:**
- соответствует таблице БД (по умолчанию — имя модели во множественном числе, например User → users);
- позволяет использовать Active Record: каждый объект модели представляет строку таблицы;
- поддерживает связи (relations), запросы (query builder), атрибуты и события.

**Основные свойства:**
- $table — имя таблицы (если отличается от стандартного);
- $primaryKey — первичный ключ (по умолчанию id);
- $fillable — список полей, доступных для массового заполнения;
- $hidden — атрибуты, скрываемые при сериализации;
- $casts — преобразования типов (например, created_at → datetime).

## Основные методы
### 🔑 Создание записи:
```php
$user = User::create([
    'name' => 'Иван',
    'email' => 'ivan@example.com',
]);
```

### 🔑 Поиск записи:
```php
$user = User::find(1); // поиск по id
$user = User::where('email', 'ivan@example.com')->first(); // первый по условию
```

### 🔑 Обновление:
```php
$user = User::find(1);
$user->name = 'Петр';
$user->save();
```

### 🔑 Удаление
```php
$user = User::find(1);
$user->delete();
```

## Связи (Relations)
Eloquent поддерживает все основные связи:
- Один к одному (hasOne)
- Один ко многим (hasMany)
- Многие к одному (belongsTo)
- Многие ко многим (belongsToMany)
- Через промежуточную модель (hasManyThrough)
- Полиморфные связи (morphOne, morphMany, morphTo)

**Пример:**
```
class Post extends Model {
    public function comments() {
        return $this->hasMany(Comment::class);
    }
}
```

## Пример использования
```php
use App\Models\User;

$user = User::create([
    'name' => 'Анна',
    'email' => 'anna@example.com',
]);

echo $user->id; // выведет ID созданного пользователя
```

**Исключения:**
- ModelNotFoundException — если используется findOrFail() или firstOrFail() и запись не найдена.
- QueryException — при ошибке SQL-запроса.


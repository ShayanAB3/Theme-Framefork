# Класс \Wordpress\ThemeHeadlessMvc\Container\Container
**Введение**
Container — это реализация IoC-контейнера (Inversion of Control), который управляет зависимостями внутри фреймворка. Он позволяет:
- Регистрировать классы и интерфейсы.
- Создавать объекты с автоматическим внедрением зависимостей (Dependency Injection).
- Работать с синглтонами.
- Вызывать методы и замыкания с автоматическим разрешением аргументов через рефлексию.
Контейнер является сердцем всей архитектуры — контроллеры, middleware, сервисы и фасады зависят от него.

## Основные возможности
### 📍 Установка и получение экземпляра контейнера
Контейнер реализован как Singleton.
```php
// Установка текущего контейнера
Container::setInstance(new Container());

// Получение контейнера
$container = Container::getInstance();
```

### 📍 Регистрация зависимостей
`bind(string $abstract, callable $concrete)`
Регистрирует класс или интерфейс в контейнере. Каждый вызов будет создавать новый объект.
```php
$container->bind(ServiceInterface::class, function($container) {
    return new ServiceImplementation();
});
```
`singleton(string $abstract, callable $concrete)`
Регистрирует синглтон. Один и тот же объект будет возвращаться при каждом вызове.
```php
$container->singleton(Database::class, function($container) {
    return new DatabaseConnection();
});
```

### 📍 Создание объектов
`make(string $abstract)`
Создаёт объект класса, разрешая все зависимости автоматически.
```php
$service = $container->make(ServiceImplementation::class);
```
- Если у класса есть зависимости в конструкторе, контейнер попытается их создать.
- Если класс не может быть создан (например, это интерфейс), будет выброшено исключение.

### 📍 Автоматическое разрешение аргументов
`getReflectorAndArgs(array|callable $callback, array $params = []): array`
Анализирует метод или функцию через рефлексию и возвращает:
- reflector — объект ReflectionMethod или ReflectionFunction.
- args — готовый список аргументов для вызова.
- callback — оригинальный callback.

**Пример:**
```php
["reflector" => $reflector, "args" => $args, "callback" => $callback] 
    = $container->getReflectorAndArgs([UserController::class, "store"]);
```

### 📍 Вызов метода или функции
`call(ReflectionMethod|ReflectionFunction $reflector, array $args, array $callback)`
Вызывает метод или функцию, передавая зависимости автоматически.
```php
$result = $container->call($reflector, $args, $callback);
```

🔹 Жизненный цикл работы контейнера
1. Регистрируешь зависимости через bind или singleton.
2. Запрашиваешь объект через make().
3. Контейнер анализирует конструктор через рефлексию и внедряет зависимости.
4. Для методов/замыканий можно использовать getReflectorAndArgs + call.
5. В итоге любой сервис в системе получает только те зависимости, которые нужны — контейнер всё собирает автоматически.

## 🔹 Пример использования:
```php
use Wordpress\ThemeHeadlessMvc\Container\Container;

// Создаём контейнер
$container = Container::getInstance();

// Регистрируем синглтон
$container->singleton(Logger::class, function($container) {
    return new Logger("app.log");
});

// Регистрируем обычный биндинг
$container->bind(UserService::class, function($container) {
    return new UserService($container->make(Logger::class));
});

// Создание объекта с автоподстановкой зависимостей
$userService = $container->make(UserService::class);
```
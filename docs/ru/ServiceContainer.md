# Service Container(Сервис контейнер)
**Service Container** — это механизм для автоматического управления зависимостями в проекте.
Он позволяет регистрировать и получать сервисы (объекты), не создавая их вручную в каждом месте кода.

> Все сервисы регистрируются в классе: `Provider\ContainerServiceProvider`
> Все сервисы регистрируются в файле находящий в `provider/ContainerServiceProvider.php`

## Методы регистрации сервисов
Контейнер поддерживает два метода регистрации:

- bind — создаёт новый экземпляр при каждом запросе.
- singleton — создаёт экземпляр только один раз и возвращает его при последующих запросах.

## Пример регистрации
```php
$this->container->bind(Auth::class, function(Container $container, string $class) {
    return new WPAuthDriver();
});
```
Разбор:
1. Auth::class — это интерфейс или абстракция, по которой будет запрашиваться сервис.
2. Второй аргумент — функция (closure), которая возвращает объект.
3. $container — сам контейнер, его можно использовать для получения других зависимостей.
4. $class — имя класса, который запрашивается.

## Пример с singleton
```php
$this->container->singleton(Mail::class, function(Container $container, string $class) {
    return new WPSMTPDriver();
});
```
В отличие от bind, метод singleton создаёт объект только один раз.

## Инициализация контейнера
ContainerServiceProvider выполняет два шага:
1. Создаёт экземпляр Container.
2. Регистрирует сервисы в методе init().
```php
public function run() {
    Container::setInstance($this->container); // делаем контейнер глобальным
    $this->init(); // регистрируем сервисы
    return $this->container;
}
```

## Получение сервиса
После регистрации сервис можно получить в любом месте, где у вас есть доступ к контейнеру:
```php
$auth = Container::getInstance()->make(Auth::class);
```

Но чаще всего контейнер сам внедряет зависимости в методы контроллеров и сервисов, например:
```php
public function test(TestRequest $request, Auth $auth) {
    // $auth будет автоматически получен из контейнера
}
```

## Примеры зарегистрированных сервисов в ContainerServiceProvider
| Абстракция | Реализация        |
| ---------- | ----------------- |
| `Auth`     | `WPAuthDriver`    |
| `Mail`     | `WPSMTPDriver`    |
| `View`     | `BladeViewDriver` |
| `File`     | `WPFileDriver`    |
| `Cookie`   | `WPCookieDriver`  |
| `Log`      | `WPLogDriver`     |
| `LogFile`  | `WPLogDriver`     |
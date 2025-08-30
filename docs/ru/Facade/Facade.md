# Фасад
Фасад — это статический интерфейс к объектам, которые находятся внутри ServiceContainer.
Он позволяет вызывать методы зарегистрированных сервисов простым и удобным способом, без явного внедрения зависимостей.

По сути, фасад — это «короткий путь» к сервисам, которые уже описаны в сервис контейнере.

## Регистрация фасадов
Все фасады регистрируются в `\Provider\FacadeServiceProvider`:
```php
<?php

namespace Provider;

class FacadeServiceProvider {
    public array $bindings = [
        \Wordpress\ThemeHeadlessMvc\Facade\Auth::class => \Wordpress\ThemeHeadlessMvc\Auth\Driver\Auth::class,
        \Wordpress\ThemeHeadlessMvc\Facade\View::class => \Wordpress\ThemeHeadlessMvc\App\View\View::class,
        \Wordpress\ThemeHeadlessMvc\Facade\Mail::class => \Wordpress\ThemeHeadlessMvc\App\Mail\Mail::class,
        \Wordpress\ThemeHeadlessMvc\Facade\Log::class => \Wordpress\ThemeHeadlessMvc\App\Log\Log::class,
    ];
}
```

### Принцип работы:
1. `\Wordpress\ThemeHeadlessMvc\Facade\Log` — фасадный класс, наследующий абстрактный `\Wordpress\ThemeHeadlessMvc\Facade`.
2. `\Wordpress\ThemeHeadlessMvc\App\Log\Log` — контракт (интерфейс), который реализуется конкретным драйвером и регистрируется в `\Provider\ContainerServiceProvider`.
3. Когда вызывается метод фасада, под капотом он обращается к контейнеру и возвращает реализацию нужного сервиса.

## Пример использования
Допустим, у нас есть сервис логирования.
Как мы можем использовать фасад:
```php
\Wordpress\ThemeHeadlessMvc\Facade\Log::info("Сообщение в лог");
```
То же самое относится к Auth, View, Mail.

## Зачем нужны фасады?
- Упрощают синтаксис — меньше кода, читается легче.
- Инкапсулируют работу с контейнером — разработчику не нужно вручную вытаскивать зависимости.
- Следуют принципам SOLID — сам сервис остаётся гибким через DI, фасад лишь предоставляет удобный интерфейс.

## Особенности реализации в проекте
- Все фасады наследуют абстрактный класс \Wordpress\ThemeHeadlessMvc\Facade.
- Каждый фасад связан с конкретным интерфейсом, который зарегистрирован в ContainerServiceProvider.
- Таким образом, фасады всегда возвращают не конкретную реализацию, а экземпляр сервиса, полученный через DI.
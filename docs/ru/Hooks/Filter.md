# Filter Hooks
## Назначение
Filter Hooks в этом фреймворке представляют собой обёртку над стандартными хуками WordPress.
Они позволяют регистрировать действия через объектно-ориентированный подход вместо написания `add_filter()` напрямую в `functions.php`.

Каждый Filter:
- является наследником `Wordpress\ThemeHeadlessMvc\Filter\Filter`;
- определяет имя хука в свойстве $name;
- может переопределять $priority и $accepted_args;
- реализует метод `handle()`, который возвращает `Closure` — обработчик события.

Таким образом, система Filter Hooks обеспечивает единообразное управление всеми хуками WordPress и упрощает их тестирование, расширение и поддержку.

## 🔑 Основные классы
`Wordpress\ThemeHeadlessMvc\Filter\Filter` - Абстрактный базовый класс для всех фильтров(filter).

Свойства:
- $name (string) — имя WordPress action hook (например, init, admin_menu, save_post).
- $priority (int, по умолчанию = 10) — приоритет выполнения.
- $accepted_args (int, по умолчанию = 1) — количество аргументов, принимаемых callback’ом.

Методы:
- abstract protected function handle(): Closure — должен вернуть обработчик для хука.
- public function run(): void — регистрирует хук в WordPress через `add_filter()`.

`Wordpress\ThemeHeadlessMvc\Filter\Filters` - Коллекция Filter-классов.
Запускает регистрацию всех переданных экшенов.

## Пример: Filter\WPMailContentType
Регистрация таксономий через событие wp_mail_content_type.

```php
<?php

namespace Filter\WPMail;

use Wordpress\ThemeHeadlessMvc\Filter\Filter;
use Closure;

class WPMailContentType extends Filter{
    public string $name = "wp_mail_content_type";
    protected function handle(): Closure{
        return function(){
            return 'text/html';
        };
    }
}
```

## Service Provider
> Все action-классы регистрируются в Provider\FilterServiceProvider.

```php
<?php

namespace Provider;

use Filter\WPMail\WPMailContentType;
use Wordpress\ThemeHeadlessMvc\Filter\Filters;

class FilterServiceProvider{
    private Filters $filters;

    public function __construct(){
        $this->filters = new Filters([
            new WPMailContentType(),
        ]);
    }

    public function run(){
        $this->filters->run();
    }
}
```
Достаточно добавить новый Filter-класс в массив — и он автоматически подключится в WordPress.

## Прямое использование (при необходимости)
Можно подключить фильтр вручную через метод run() объекта:
```php
$filter = new \Filter\WPMail\WPMailContentType();
$filter->run();
```
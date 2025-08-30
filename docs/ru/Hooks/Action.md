# Action Hooks
## Назначение
Action Hooks в этом фреймворке представляют собой обёртку над стандартными хуками WordPress.
Они позволяют регистрировать действия через объектно-ориентированный подход вместо написания `add_action()` напрямую в `functions.php`.

Каждый Action:
- является наследником `Wordpress\ThemeHeadlessMvc\Action\Action`;
- определяет имя хука в свойстве $name;
- может переопределять $priority и $accepted_args;
- реализует метод `handle()`, который возвращает `Closure` — обработчик события.

Таким образом, система Action Hooks обеспечивает единообразное управление всеми хуками WordPress и упрощает их тестирование, расширение и поддержку.

## 🔑 Основные классы
`Wordpress\ThemeHeadlessMvc\Action\Action` - Абстрактный базовый класс для всех экшенов(action).

Свойства:
- $name (string) — имя WordPress action hook (например, init, admin_menu, save_post).
- $priority (int, по умолчанию = 10) — приоритет выполнения.
- $accepted_args (int, по умолчанию = 1) — количество аргументов, принимаемых callback’ом.

Методы:
- abstract protected function handle(): Closure — должен вернуть обработчик для хука.
- public function run(): void — регистрирует хук в WordPress через `add_action()`.

`Wordpress\ThemeHeadlessMvc\Action\Actions` - Коллекция Action-классов.
Запускает регистрацию всех переданных экшенов.

## Пример: Action\Init
Регистрация таксономий через событие init.

```php
<?php

namespace Action;

use Closure;
use Wordpress\ThemeHeadlessMvc\Action\Action;

class Init extends Action {
    public string $name = 'init';

    protected function handle(): Closure {
        return function() {
            register_taxonomy('product_model', 'product', [
                'label' => 'Модели',
                'hierarchical' => false,
                'show_ui' => true,
                'show_admin_column' => true,
                'rewrite' => ['slug' => 'model'],
            ]);

            register_taxonomy('product_generation', 'product', [
                'label' => 'Поколений',
                'hierarchical' => false,
                'show_ui' => true,
                'show_admin_column' => true,
                'rewrite' => ['slug' => 'generation'],
            ]);
        };
    }
}
```

## Service Provider
> Все action-классы регистрируются в Provider\ActionServiceProvider.

```
<?php

namespace Provider;
use Action\Init;

use Wordpress\ThemeHeadlessMvc\Action\Actions;

class ActionServiceProvider {
    private Actions $actions;

    public function __construct() {
        $this->actions = new Actions([
            new Init()
        ]);
    }

    public function run() {
        $this->actions->run();
    }
}
```
Достаточно добавить новый Action-класс в массив — и он автоматически подключится в WordPress.

## Прямое использование (при необходимости)
Можно подключить экшен вручную через метод run() объекта:
```
$action = new \Action\Init();
$action->run();
```
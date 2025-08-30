# Посредник (Middleware)
Middleware — это прослойки между маршрутом и исполнением контроллера. Они позволяют выполнять дополнительную обработку перед вызовом метода контроллера (например, проверку авторизации, логирование или фильтрацию данных).

> Все Middleware находятся в папке `middleware`

Каждый middleware должен наследовать базовый абстрактный класс:
```php
<?php

namespace Wordpress\ThemeHeadlessMvc\Middleware;

use Wordpress\ThemeHeadlessMvc\Container\Container;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;

abstract class Middleware {
    abstract public function handle(Container $container, Controller $controller, string $action);
}
```

## Пример: AuthMiddleware
Простейший middleware для проверки доступа:
```php
<?php

namespace Middleware;

use Wordpress\ThemeHeadlessMvc\Auth\Exception\AuthException;
use Wordpress\ThemeHeadlessMvc\Container\Container;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;
use Wordpress\ThemeHeadlessMvc\Facade\Auth;
use Wordpress\ThemeHeadlessMvc\Middleware\Middleware;

class AuthMiddleware extends Middleware{
    public function handle(Container $container,Controller $controller,string $action){
        ["reflector" => $reflector, "args" => $args, "callback" => $callback] = $container->getReflectorAndArgs([$controller, $action]);
        if(!Auth::checkLogin()){
            throw new AuthException(403,"Your session is invalid or you are not logged in");
        }
        return $container->call($reflector, $args, $callback);
    }
}
```

## Подключение Middleware
Middleware можно назначить на маршрут с помощью метода `middleware()` после его объявления.
```php
$route
    ->get("profile", new UserController(), "index")
    ->middleware(new AuthMiddleware());
```

Таким образом, при обращении к маршруту profile, сначала выполнится AuthMiddleware, а затем метод index контроллера UserController.
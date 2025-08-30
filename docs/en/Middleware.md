# Middleware

## Purpose
Middleware are layers between a route and the execution of a controller.  
They allow you to perform additional processing **before calling a controller method**, such as:  
- authorization checks;  
- logging;  
- data filtering or transformation.  

> All middleware classes are located in the `middleware` folder.

---

## Base Class
Each middleware must extend the abstract base class:

```php
<?php

namespace Wordpress\ThemeHeadlessMvc\Middleware;

use Wordpress\ThemeHeadlessMvc\Container\Container;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;

abstract class Middleware {
    abstract public function handle(Container $container, Controller $controller, string $action);
}
```

---

## Example: AuthMiddleware

A simple middleware for access validation:

```php
<?php

namespace Middleware;

use Wordpress\ThemeHeadlessMvc\Auth\Exception\AuthException;
use Wordpress\ThemeHeadlessMvc\Container\Container;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;
use Wordpress\ThemeHeadlessMvc\Facade\Auth;
use Wordpress\ThemeHeadlessMvc\Middleware\Middleware;

class AuthMiddleware extends Middleware {
    public function handle(Container $container, Controller $controller, string $action) {
        ["reflector" => $reflector, "args" => $args, "callback" => $callback] =
            $container->getReflectorAndArgs([$controller, $action]);

        if (!Auth::checkLogin()) {
            throw new AuthException(403, "Your session is invalid or you are not logged in");
        }

        return $container->call($reflector, $args, $callback);
    }
}
```

---

## Attaching Middleware

Middleware can be assigned to a route using the `middleware()` method after its declaration:

```php
$route
    ->get("profile", new UserController(), "index")
    ->middleware(new AuthMiddleware());
```

In this example, when accessing the `profile` route:

1. The `AuthMiddleware` will run first;
2. If successful, the `index` method of the `UserController` will be executed.
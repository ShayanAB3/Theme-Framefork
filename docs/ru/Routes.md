# Маршутизация
Маршруты используются для связывания URL-адресов с определёнными методами контроллеров.
Когда пользователь обращается к заданному URL, фреймворк вызывает соответствующий метод контроллера, указанный в маршруте.
Все маршруты находятся в папке: `routes` 

### Пример объявления маршрута:
```$route->get("user", new UserController(), "index");```
1. get — HTTP-метод, который будет обрабатываться. В данном случае это GET, т.е. запросы на получение данных.
2. "user" — путь URL, по которому будет доступен маршрут. Например, https://example.com/brands.
3. new UserController() — экземпляр контроллера, который будет обрабатывать запрос.
4. "index" — метод контроллера, который будет вызван при обращении к маршруту.

### Примеры других типов маршрутов:
```php
$route->post("brands", new UserController(), "store");   // Создание записи
$route->put("brands/(?P<id>\d+)", new UserController(), "update"); // Обновление записи
$route->delete("brands/(?P<id>\d+)", new UserController(), "destroy"); // Удаление записи
```

### Поддержка параметров
Вы можете указывать параметры в фигурных скобках. Пример кода:
```php
$route->get("user/{id}", new UserController(), "show");
```
При обращении к `user/5` метод show получит значение 5 в качестве параметра.

### Поддержка middleware
Middleware можно подключить с помощью метода middleware() после объявления маршрута.
Пример кода:
```php
$route->get("profile", new UserController(), "index")->middleware(new AuthMiddleware());
```
В этом примере:
При запросе на /profile сначала сработает AuthMiddleware.
Если middleware вернёт ошибку (например, 401 Unauthorized), контроллер вызван не будет.
Если middleware разрешит выполнение, управление перейдёт в UserController@index.

### RouteServiceProdiver
RouteServiceProvider — это центральная точка регистрации маршрутов в проекте.
Он отвечает за:
1. Загрузку классов маршрутов (ApiRoutes, WebRoutes, кастомные);
2. Объединение всех маршрутов в единый список;
3. Передачу маршрутов в WordPress REST API (register_rest_route)

**Основная структура**
Код RouteServiceProvider:
```php
<?php

namespace Provider;

use Routes\ApiRoutes;
use Routes\WebRoutes;
use Wordpress\ThemeHeadlessMvc\Route\RegisterRoute;
use Wordpress\ThemeHeadlessMvc\Route\Route;
use Wordpress\ThemeHeadlessMvc\Route\Routes;

class RouteServiceProvider{
    public string $api = "wp/v1";
    public string $web = "web";

    private Routes $routes;
    private Routes $webRoutes;

    private RegisterRoute $route;
    private RegisterRoute $webRoute;

    public function __construct(){
        $this->routes = new Routes();
        $this->webRoutes = new Routes();

        $this->route = new ApiRoutes();
        $this->webRoute = new WebRoutes();
    }

    public function getApiRoutes(): array{
        $route = new Route($this->routes);
        $this->route->register($route);
        return $this->routes->get();
    }

    public function getWebRoutes() : array{
        $route = new Route($this->webRoutes);
        $this->webRoute->register($route);
        return $this->webRoutes->get();
    }
}
```

**Как он работает (без “капота”)**
Задаёт базовый префикс API
- Свойство $api — это путь, с которого будут начинаться API-маршруты.
- Например: /wp-json/wp/v1/...

Хранит список маршрутов
- В объекте $routes собираются все зарегистрированные пути.

Вызывает классы маршрутов
- Каждый класс маршрутов (ApiRoutes, WebRoutes, кастомные) получает объект Route и регистрирует свои маршруты.

Возвращает список для регистрации
- Метод getApiRoutes() отдаёт готовый массив маршрутов для , который используется WordPress для фактической регистрации.


## Типы маршутизаций
В проекте маршруты разделяются на два основных типа:
1. **ApiRoutes**
> Используются для построения API (REST или JSON).
Пример кода:
```php
<?php

namespace Routes;

use Controller\Contoller\BrandController;
use Wordpress\ThemeHeadlessMvc\Route\Route;
use Wordpress\ThemeHeadlessMvc\Route\RegisterRoute;

class ApiRoutes extends RegisterRoute {
    public function register(Route $route) : Route {
        $route->get("user", new UserController(), "index");
        return $route;
    }
}
```
- Назначение: работать с API-запросами (возврат JSON, авторизация по токенам и т. д.).
- Пример конечной точки: `/wp-json/wp/v1/user`

2. **WebRoutes**
Используются для обычных веб-страниц (рендеринг HTML).
Пример кода:
```php
<?php

namespace Routes;

use Controller\HomeController;
use Wordpress\ThemeHeadlessMvc\Route\Route;
use Wordpress\ThemeHeadlessMvc\Route\RegisterRoute;

class WebRoutes extends RegisterRoute {
    public function register(Route $route) : Route {
        $route->get("/", new HomeController(), "index");
        return $route;
    }
}
```
- Назначение: обслуживать запросы, возвращающие HTML-страницы.
- Пример конечной точки: `/`

## Регистрация кастомных маршрутов
Чтобы добавить свой тип маршрутизации (например, AdminRoutes):

### Шаг 1 — Создайте класс
Класс рекомендуется создать в папке `routes`
```php
<?php

namespace Routes;

use Controller\AdminController;
use Wordpress\ThemeHeadlessMvc\Route\Route;
use Wordpress\ThemeHeadlessMvc\Route\RegisterRoute;

class AdminRoutes extends RegisterRoute {
    public function register(Route $route) : Route {
        $route->get("admin/dashboard", new AdminController(), "index");
        return $route;
    }
}
```

### Шаг 2 — Зарегистрируйте в RouteServiceProvider
Откройте файл RouteServiceProvider.php и добавьте новый класс в __construct или в метод регистрации:
```php
<?php

namespace Provider;

use Routes\ApiRoutes;
use Routes\WebRoutes;
use Routes\AdminRoutes;
use Wordpress\ThemeHeadlessMvc\Route\RegisterRoute;
use Wordpress\ThemeHeadlessMvc\Route\Route;
use Wordpress\ThemeHeadlessMvc\Route\Routes;

class RouteServiceProvider {
    public string $api = "wp/v1";
    private Routes $routes;

    //Класс стандартных маршрутов
    private ApiRoutes $apiRoutes;
    private WebRoutes $webRoutes;

    //Кастомный маршрут
    private AdminRoutes $adminRoutes;

    public function __construct() {
        $this->routes = new Routes();

        //Класс стандартных маршрутов
        $this->apiRoutes = new ApiRoutes();
        $this->webRoutes = new WebRoutes();

        //Кастомный маршрут
        $this->adminRoutes = new AdminRoutes();
    }

    public function getRoutes(): array {
        $route = new Route($this->routes);

        // Регистрируем стандартные
        $this->apiRoutes->register($route);
        $this->apiRoutes->register($route);

        // Регистрируем кастомные
        $this->adminRoutes->register(new Route($this->routes));

        return $this->routes->get();
    }
}
```
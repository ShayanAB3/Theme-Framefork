# Routing

## Purpose
Routes are used to link URLs with specific controller methods.  
When a user requests a given URL, the framework calls the corresponding controller method defined in the route.  

👉 All routes are stored in the `routes` folder.  

---

### Example of defining a route:
```php
$route->get("user", new UserController(), "index");
```

1. **get** — The HTTP method to handle. In this case, GET is used for retrieving data.
2. **"user"** — The URL path where the route will be available (e.g., `https://example.com/brands`).
3. **new UserController()** — The controller instance that will handle the request.
4. **"index"** — The controller method to be executed when the route is called.

---

### Examples of other route types:

```php
$route->post("brands", new UserController(), "store");        // Create a record
$route->put("brands/(?P<id>\d+)", new UserController(), "update");   // Update a record
$route->delete("brands/(?P<id>\d+)", new UserController(), "destroy"); // Delete a record
```

---

### Parameter support

You can specify parameters in curly braces. Example:

```php
$route->get("user/{id}", new UserController(), "show");
```

Calling `user/5` will pass the value `5` as a parameter to the `show` method.

---

### Middleware support

Middleware can be attached to a route using the `middleware()` method:

```php
$route->get("profile", new UserController(), "index")->middleware(new AuthMiddleware());
```

In this example:

* On a request to `/profile`, **AuthMiddleware** will run first.
* If the middleware returns an error (e.g., 401 Unauthorized), the controller will not be called.
* If middleware allows it, control is passed to `UserController@index`.

---

### RouteServiceProvider

The **RouteServiceProvider** is the central entry point for registering routes.

It is responsible for:

1. Loading route classes (`ApiRoutes`, `WebRoutes`, custom ones).
2. Combining all routes into a single list.
3. Passing routes to WordPress REST API via `register_rest_route`.

**Basic structure:**

```php
<?php

namespace Provider;

use Routes\ApiRoutes;
use Wordpress\ThemeHeadlessMvc\Route\RegisterRoute;
use Wordpress\ThemeHeadlessMvc\Route\Route;
use Wordpress\ThemeHeadlessMvc\Route\Routes;

class RouteServiceProvider {
    public string $api = "wp/v1";
    private Routes $routes;

    private RegisterRoute $route;
    
    public function __construct() {
        $this->routes = new Routes();
        $this->route = new ApiRoutes();
    }

    public function getRoutes(): array {
        $route = new Route($this->routes);
        $this->route->register($route);

        return $this->routes->get();
    }
}
```

**How it works (under the hood):**

* **Defines a base API prefix** → `$api` sets the starting path for API routes (e.g., `/wp-json/wp/v1/...`).
* **Stores all routes** → The `$routes` object collects all registered paths.
* **Calls route classes** → Each route class (`ApiRoutes`, `WebRoutes`, custom ones) registers its routes.
* **Returns list for registration** → `getRoutes()` outputs the array used by WordPress for actual registration.

---

## Types of Routes

In the project, routes are divided into two main types:

### 1. **ApiRoutes**

Used for building APIs (REST or JSON).

```php
<?php

namespace Routes;

use Controller\UserController;
use Wordpress\ThemeHeadlessMvc\Route\Route;
use Wordpress\ThemeHeadlessMvc\Route\RegisterRoute;

class ApiRoutes extends RegisterRoute {
    public function register(Route $route) : Route {
        $route->get("user", new UserController(), "index");
        return $route;
    }
}
```

* **Purpose**: Work with API requests (JSON responses, token-based auth, etc.).
* **Example endpoint**: `/wp-json/wp/v1/user`

---

### 2. **WebRoutes**

Used for normal web pages (HTML rendering).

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

* **Purpose**: Serve requests that return HTML pages.
* **Example endpoint**: `/`

---

## Registering Custom Routes

To add your own type of routing (e.g., **AdminRoutes**):

### Step 1 — Create a class

Create it inside the `routes` folder:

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

---

### Step 2 — Register in RouteServiceProvider

Edit `RouteServiceProvider.php` and add your new class:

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

    // Default route classes
    private ApiRoutes $apiRoutes;
    private WebRoutes $webRoutes;

    // Custom route
    private AdminRoutes $adminRoutes;

    public function __construct() {
        $this->routes = new Routes();

        // Default routes
        $this->apiRoutes = new ApiRoutes();
        $this->webRoutes = new WebRoutes();

        // Custom routes
        $this->adminRoutes = new AdminRoutes();
    }

    public function getRoutes(): array {
        $route = new Route($this->routes);

        // Register default
        $this->apiRoutes->register($route);
        $this->webRoutes->register($route);

        // Register custom
        $this->adminRoutes->register(new Route($this->routes));

        return $this->routes->get();
    }
}
```
# Class `\Wordpress\ThemeHeadlessMvc\Container\Container`

## Introduction
The **Container** is an implementation of an IoC (Inversion of Control) container that manages dependencies within the framework.  
It allows you to:
- Register classes and interfaces.  
- Create objects with automatic dependency injection.  
- Work with singletons.  
- Invoke methods and closures with automatic argument resolution via reflection.  

The container is the core of the entire architecture — controllers, middleware, services, and facades depend on it.

---

## Key Features

### 📍 Setting and Retrieving the Container Instance
The container is implemented as a **Singleton**.
```php
// Set the current container
Container::setInstance(new Container());

// Get the container instance
$container = Container::getInstance();
```

---

### 📍 Registering Dependencies

`bind(string $abstract, callable $concrete)`
Registers a class or interface in the container. Each call will create a **new object**.

```php
$container->bind(ServiceInterface::class, function($container) {
    return new ServiceImplementation();
});
```

`singleton(string $abstract, callable $concrete)`
Registers a **singleton**. The same object will be returned on each call.

```php
$container->singleton(Database::class, function($container) {
    return new DatabaseConnection();
});
```

---

### 📍 Creating Objects

`make(string $abstract)`
Creates an object of the given class, automatically resolving all dependencies.

```php
$service = $container->make(ServiceImplementation::class);
```

* If the class has dependencies in its constructor, the container will attempt to create them.
* If the class cannot be instantiated (e.g., it’s an interface), an exception will be thrown.

---

### 📍 Automatic Argument Resolution

`getReflectorAndArgs(array|callable $callback, array $params = []): array`
Analyzes a method or function via reflection and returns:

* **reflector** — a `ReflectionMethod` or `ReflectionFunction` object.
* **args** — a ready-to-use list of arguments for invocation.
* **callback** — the original callback.

**Example:**

```php
["reflector" => $reflector, "args" => $args, "callback" => $callback] 
    = $container->getReflectorAndArgs([UserController::class, "store"]);
```

---

### 📍 Invoking a Method or Function

`call(ReflectionMethod|ReflectionFunction $reflector, array $args, array $callback)`
Invokes a method or function, automatically passing dependencies.

```php
$result = $container->call($reflector, $args, $callback);
```

---

### 🔹 Container Lifecycle

1. Register dependencies using `bind()` or `singleton()`.
2. Request an object via `make()`.
3. The container analyzes the constructor via reflection and injects dependencies.
4. For methods/closures, use `getReflectorAndArgs` + `call`.
5. Any service in the system receives only the dependencies it needs — the container assembles everything automatically.

---

## 🔹 Example Usage

```php
use Wordpress\ThemeHeadlessMvc\Container\Container;

// Get the container instance
$container = Container::getInstance();

// Register a singleton
$container->singleton(Logger::class, function($container) {
    return new Logger("app.log");
});

// Register a regular binding
$container->bind(UserService::class, function($container) {
    return new UserService($container->make(Logger::class));
});

// Create an object with automatic dependency injection
$userService = $container->make(UserService::class);
```

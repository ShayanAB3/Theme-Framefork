# Service Container

## What is it?
The **Service Container** is a mechanism for automatic dependency management in the project.  
It allows registering and retrieving services (objects) without manually creating them everywhere in the code.  

> All services are registered in the class: `Provider\ContainerServiceProvider`  
> File location: `provider/ContainerServiceProvider.php`  

---

## Service Registration Methods
The container supports two ways of registering services:

- **bind** — creates a **new instance** every time it is requested.  
- **singleton** — creates the instance only once and returns the same instance on subsequent requests.  

---

## Example: bind
```php
$this->container->bind(Auth::class, function(Container $container, string $class) {
    return new WPAuthDriver();
});
```

Explanation:

1. **Auth::class** — the interface or abstraction that will be requested.
2. **Second argument** — a closure that returns the actual object.
3. **\$container** — the container itself, can be used to resolve other dependencies.
4. **\$class** — the requested class name.

---

## Example: singleton

```php
$this->container->singleton(Mail::class, function(Container $container, string $class) {
    return new WPSMTPDriver();
});
```

Unlike `bind`, the `singleton` method creates the object only once and reuses it afterward.

---

## Container Initialization

The **ContainerServiceProvider** performs two steps:

1. Creates a new `Container` instance.
2. Registers all services in the `init()` method.

```php
public function run() {
    Container::setInstance($this->container); // make the container global
    $this->init(); // register services
    return $this->container;
}
```

---

## Retrieving a Service

Once registered, you can retrieve a service anywhere in the project where you have access to the container:

```php
$auth = Container::getInstance()->make(Auth::class);
```

But in most cases, the container **automatically injects dependencies** into controllers and services:

```php
public function test(TestRequest $request, Auth $auth) {
    // $auth is automatically resolved from the container
}
```

---

## Examples of Registered Services (ContainerServiceProvider)

| Abstraction | Implementation    |
| ----------- | ----------------- |
| `Auth`      | `WPAuthDriver`    |
| `Mail`      | `WPSMTPDriver`    |
| `View`      | `BladeViewDriver` |
| `File`      | `WPFileDriver`    |
| `Cookie`    | `WPCookieDriver`  |
| `Log`       | `WPLogDriver`     |
| `LogFile`   | `WPLogDriver`     |
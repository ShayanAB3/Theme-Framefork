# Facade
A **Facade** is a static interface to objects that live inside the **ServiceContainer**.  
It allows you to call methods of registered services in a simple and convenient way without explicitly injecting dependencies.

Essentially, a facade is a **“shortcut”** to services that are already defined in the service container.


## Registering Facades
All facades are registered in `\Provider\FacadeServiceProvider`:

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



## How It Works
1. `\Wordpress\ThemeHeadlessMvc\Facade\Log` — a facade class that extends the abstract `\Wordpress\ThemeHeadlessMvc\Facade`.
2. `\Wordpress\ThemeHeadlessMvc\App\Log\Log` — a contract (interface) that is implemented by a concrete driver and registered in `\Provider\ContainerServiceProvider`.
3. When a facade method is called, under the hood it asks the container to resolve and return the corresponding service implementation.


## Example Usage
Suppose we have a logging service.
We can use its facade like this:

```php
\Wordpress\ThemeHeadlessMvc\Facade\Log::info("Message written to log");
```

The same principle applies to **Auth**, **View**, and **Mail** facades.


## Why Use Facades?
* **Simplified syntax** — less code, easier to read.
* **Encapsulation of container logic** — no need to manually resolve dependencies.
* **SOLID-friendly** — the service itself stays flexible via dependency injection (DI), while the facade provides a convenient interface.



## Implementation Details in This Project
* All facades extend the abstract class `\Wordpress\ThemeHeadlessMvc\Facade`.
* Each facade is linked to a specific interface that is registered in `ContainerServiceProvider`.
* Facades always return a service instance resolved via DI, not a hardcoded implementation.

# Action Hooks

## Purpose
**Action Hooks** in this framework are a wrapper around standard WordPress hooks.  
They allow you to register actions using an **object-oriented approach** instead of writing `add_action()` directly in `functions.php`.

Each Action:
- Extends `Wordpress\ThemeHeadlessMvc\Action\Action`.  
- Defines the hook name in the `$name` property.  
- Can override `$priority` and `$accepted_args`.  
- Implements the `handle()` method, which returns a `Closure` — the event handler.  

This system ensures consistent management of all WordPress hooks and simplifies their testing, extension, and maintenance.

---

## 🔑 Core Classes

### `Wordpress\ThemeHeadlessMvc\Action\Action`  
Abstract base class for all action hooks.  

**Properties:**
- `$name` (`string`) — the WordPress action hook name (e.g., `init`, `admin_menu`, `save_post`).  
- `$priority` (`int`, default = 10) — execution priority.  
- `$accepted_args` (`int`, default = 1) — number of arguments accepted by the callback.  

**Methods:**
- `abstract protected function handle(): Closure` — must return the callback handler for the hook.  
- `public function run(): void` — registers the hook in WordPress via `add_action()`.  

---

### `Wordpress\ThemeHeadlessMvc\Action\Actions`  
A collection of Action classes.  
Responsible for registering all provided actions.

---

## Example: `Action\Init`
Registering taxonomies via the `init` event.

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
                'label' => 'Models',
                'hierarchical' => false,
                'show_ui' => true,
                'show_admin_column' => true,
                'rewrite' => ['slug' => 'model'],
            ]);

            register_taxonomy('product_generation', 'product', [
                'label' => 'Generations',
                'hierarchical' => false,
                'show_ui' => true,
                'show_admin_column' => true,
                'rewrite' => ['slug' => 'generation'],
            ]);
        };
    }
}
```

---

## Service Provider

All action classes are registered inside `Provider\ActionServiceProvider`.

```php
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

👉 To add a new Action class, simply include it in the array — it will be automatically registered in WordPress.

---

## Direct Usage (if necessary)

You can also register an action manually using the `run()` method:

```php
$action = new \Action\Init();
$action->run();
```
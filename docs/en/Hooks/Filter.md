# Filter Hooks

## Purpose
**Filter Hooks** in this framework are a wrapper around standard WordPress hooks.  
They allow you to register filters using an **object-oriented approach** instead of writing `add_filter()` directly in `functions.php`.

Each Filter:
- Extends `Wordpress\ThemeHeadlessMvc\Filter\Filter`.  
- Defines the hook name in the `$name` property.  
- Can override `$priority` and `$accepted_args`.  
- Implements the `handle()` method, which returns a `Closure` — the filter handler.  

This system ensures consistent management of all WordPress filters and simplifies their testing, extension, and maintenance.

---

## 🔑 Core Classes

### `Wordpress\ThemeHeadlessMvc\Filter\Filter`  
Abstract base class for all filters.

**Properties:**
- `$name` (`string`) — the WordPress filter hook name (e.g., `the_content`, `wp_mail_content_type`, `excerpt_length`).  
- `$priority` (`int`, default = 10) — execution priority.  
- `$accepted_args` (`int`, default = 1) — number of arguments accepted by the callback.  

**Methods:**
- `abstract protected function handle(): Closure` — must return the handler for the filter.  
- `public function run(): void` — registers the hook in WordPress via `add_filter()`.  

---

### `Wordpress\ThemeHeadlessMvc\Filter\Filters`  
A collection of Filter classes.  
Responsible for registering all provided filters.

---

## Example: `Filter\WPMailContentType`
Forcing WordPress emails to be sent as HTML by hooking into `wp_mail_content_type`.

```php
<?php

namespace Filter\WPMail;

use Wordpress\ThemeHeadlessMvc\Filter\Filter;
use Closure;

class WPMailContentType extends Filter {
    public string $name = "wp_mail_content_type";

    protected function handle(): Closure {
        return function() {
            return 'text/html';
        };
    }
}
```

---

## Service Provider

All filter classes are registered inside `Provider\FilterServiceProvider`.

```php
<?php

namespace Provider;

use Filter\WPMail\WPMailContentType;
use Wordpress\ThemeHeadlessMvc\Filter\Filters;

class FilterServiceProvider {
    private Filters $filters;

    public function __construct() {
        $this->filters = new Filters([
            new WPMailContentType(),
        ]);
    }

    public function run() {
        $this->filters->run();
    }
}
```

👉 To add a new Filter class, simply include it in the array — it will be automatically registered in WordPress.

---

## Direct Usage (if necessary)

You can also register a filter manually using the `run()` method:

```php
$filter = new \Filter\WPMail\WPMailContentType();
$filter->run();
```

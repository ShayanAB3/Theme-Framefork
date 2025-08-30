# Facade `\Wordpress\ThemeHeadlessMvc\Facade\View`

## Purpose
The **View** facade provides a simple and convenient way to render templates.  
It wraps the contract `\Wordpress\ThemeHeadlessMvc\App\View\View` and allows rendering HTML templates with passed data, without directly interacting with the container.

---

## Available Methods
### 🔑 Core methods (forwarded from `ViewContract`)
```php
View::render(string $template, array $data): string
```

> Renders the specified template and returns an HTML string.

**Parameters:**

* `$template` — template name or path;
* `$data` — array of data that will be available inside the template.

**Returns:**

* `string` — the generated HTML code.

---

## Usage Example

```php
<?php

use Wordpress\ThemeHeadlessMvc\Facade\View;

// Render the "profile.blade.php" template with data
$html = View::render('profile', [
    'name' => 'John',
    'email' => 'john@example.com',
]);

echo $html;
```
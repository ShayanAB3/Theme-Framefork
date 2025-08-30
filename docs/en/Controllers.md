# Controllers

Controllers are classes responsible for handling HTTP requests and returning responses.  
In this project, controllers extend the base class `Wordpress\ThemeHeadlessMvc\Controller\Controller`.

---

## Example Controller

In the `controller` directory, create a file `TestController.php` and add the following code:

```php
<?php

namespace Controller;

use Wordpress\ThemeHeadlessMvc\Controller\Controller;
use Validate\FormRequest\Request;
use Wordpress\ThemeHeadlessMvc\Facade\Auth;

class TestController extends Controller
{
    public function test(Request $request, Auth $auth)
    {
        return $request->getParams();
    }
}
```

---

## Key Features

### 1. Inheritance from `Wordpress\ThemeHeadlessMvc\Controller\Controller`

All controllers must extend the base `Controller` class.
This provides access to built-in methods and ensures architectural consistency.

---

### 2. Automatic Dependency Injection (Service Container)

Controller dependencies are automatically resolved and passed into the method when invoked.

**Examples:**

* `Validate\FormRequest\Request $request` — an object for working with input data and validation.
* `Auth $auth` — a service for handling authentication.

---

### 3. Controller Methods

* The method name is specified in the route.
* Method parameters are automatically resolved if they are registered in the container.
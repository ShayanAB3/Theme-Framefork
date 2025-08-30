# FormRequest

## Purpose
`FormRequest` is an abstract class that defines input parameters for REST routes.  
It allows you to **validate and type-check** incoming data in accordance with the WordPress `register_rest_route` syntax.

All controllers in the project should work with `FormRequest`:
- either by using the base `\Validate\FormRequest\Request`;  
- or by creating a custom subclass with its own validation rules.  

This ensures a unified approach to parameter handling, validation, and data sanitization.

---

## Available Methods

### Get all parameters
```php
<?php
use Validate\FormRequest\Request;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;

class AuthController extends Controller {
    public function register(Request $request) {
        return $request->getParams();
    }
}
```

> Returns all request parameters (`$request->get_params()`).

---

### Get a specific parameter

```php
<?php
use Validate\FormRequest\Request;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;

class AuthController extends Controller {
    public function register(Request $request) {
        return $request->login;
    }
}
```

> Retrieves a parameter value by name.
> Automatically calls `$request->get_param($name)`.

---

### Get an uploaded file

```php
<?php
use Validate\FormRequest\Request;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;

class AuthController extends Controller {
    public function register(Request $request) {
        return $request->getFile();
    }
}
```

> The structure mirrors `$_FILES`, but in a more convenient format.

**Example structure:**

```php
[
    'myfile' => [
        'name'     => 'example.png',   // original filename from client
        'type'     => 'image/png',     // MIME type (provided by browser)
        'tmp_name' => '/tmp/php12345', // temporary file path on server
        'error'    => 0,               // error code (0 = UPLOAD_ERR_OK)
        'size'     => 123456           // file size in bytes
    ]
]
```

---

## Validation Rules

Each parameter is described according to the `register_rest_route` standard:

```php
'parameter_name' => [
    'required' => true,                // whether the parameter is required
    'default' => 'value',              // default value
    'description' => 'Parameter info', // description of the parameter
    'type' => 'string',                // 'string', 'integer', 'boolean', 'array', 'number', 'object'
    'format' => 'date-time',           // or 'email', 'uri', 'uuid', ...
    'enum' => ['one', 'two', 'three'], // restrict allowed values
    'validate_callback' => function($param, $request, $key) {
        return is_numeric($param);     // custom validation
    },
    'sanitize_callback' => function($param, $request, $key) {
        return absint($param);         // sanitize value
    },
]
```

---

## Example: Creating a Custom FormRequest

In the `validate/FormRequest` directory, create the file `RegisterRequest.php` and add the following code:

```php
<?php

namespace Validate\FormRequest\Auth;

use Wordpress\ThemeHeadlessMvc\Validate\FormRequest\FormRequest;

class RegisterRequest extends FormRequest {
    public function rules(): array {
        return [
            'login' => ['required' => true, 'type' => 'string'],
            'password' => ['required' => true, 'type' => 'string'],
            'username' => ['required' => true, 'type' => 'string'],
            'confirm_key' => ['required' => true, 'type' => 'string']
        ];
    }
}
```

---

## Usage in a Controller

```php
<?php
use Validate\FormRequest\Auth\RegisterRequest;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;

class AuthController extends Controller {
    public function register(RegisterRequest $request) {
        $login = $request->login;
        $password = $request->password;

        return [
            'status' => 'ok',
            'user' => $login,
        ];
    }
}
```
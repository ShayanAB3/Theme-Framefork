# FormRequest
## Назначение
`FormRequest` — это абстрактный класс, который описывает входные параметры для REST-маршрутов.
Он позволяет валидировать и типизировать входные данные в соответствии с синтаксисом функции WordPress `register_rest_route`.

Все контроллеры в проекте должны работать через FormRequest:
- либо использовать базовый `\Validate\FormRequest\Request`;
- либо создавать модифицированный класс-наследник с собственными правилами.

Таким образом обеспечивается единообразная работа с параметрами, валидацией и фильтрацией данных.

## Доступные методы
### Возвращение всех параметров:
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

> Возвращает все параметры запроса `$request->get_params()`.

### Получение нужного параметра:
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

> Получение значения параметра по имени.
> Автоматически обращается к `$request->get_param($name)`.

### Получение файла:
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
> То есть структура полностью повторяет $_FILES, только в удобном виде.

**Пример структуры:**
```php
[
    'myfile' => [
        'name'     => 'example.png',   // исходное имя файла на компьютере клиента
        'type'     => 'image/png',     // MIME-тип файла (определён браузером)
        'tmp_name' => '/tmp/php12345', // путь к временному файлу на сервере
        'error'    => 0,               // код ошибки (0 = UPLOAD_ERR_OK)
        'size'     => 123456           // размер файла в байтах
    ]
]
```

### Правила валидаций
> Каждый параметр описывается по стандарту register_rest_route:

```php
'parameter_name' => [
    'required' => true, // Обязателен ли параметр
    'default' => 'значение', // Значение по умолчанию
    'description' => 'Описание параметра',
    'type' => 'string', // 'string', 'integer', 'boolean', 'array', 'number', 'object'
    'format' => 'date-time', // или 'email', 'uri', 'uuid', ...
    'enum' => ['one', 'two', 'three'], // Ограничение допустимых значений
    'validate_callback' => function($param, $request, $key) {
        return is_numeric($param); // Кастомная проверка
    },
    'sanitize_callback' => function($param, $request, $key) {
        return absint($param); // Очистка значения
    },
]
```

### Пример создание кастомного FormRequest:
В каталоге `validate/FormRequest` нужно создать файл `RegisterRequest.php` и добавить в него код, приведённый в примере:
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

### Использование в контроллере:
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
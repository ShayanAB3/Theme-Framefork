# Контроллеры
Контроллеры — это классы, которые обрабатывают HTTP-запросы и возвращают ответ.
В проекте контроллеры наследуются от базового класса `Wordpress\ThemeHeadlessMvc\Controller\Controller`:

**Пример контроллера:**
В каталоге `controller` нужно создать файл `TestController.php` и добавить в него код, приведённый в примере:
```php
<?php

namespace Controller;

use Wordpress\ThemeHeadlessMvc\Controller\Controller;
use Validate\FormRequest\Request;
use \Wordpress\ThemeHeadlessMvc\Facade\Auth;

class TestController extends Controller
{
    public function test(Request $request, Auth $auth)
    {
        return $request->getParams();
    }
}
```
**Основные особенности**
1. Наследование от `Wordpress\ThemeHeadlessMvc\Controller\Controller`
> Все контроллеры должны расширять базовый `Wordpress\ThemeHeadlessMvc\Controller\Controller`.
> Это обеспечивает доступ к встроенным методам и согласованность архитектуры.

2. Автоматическое внедрение зависимостей (Service Container)
Зависимости контроллера автоматически создаются и передаются в метод при вызове.
Например:
- `Validate\FormRequest\Request` $request — объект для работы с входными данными и валидацией.
- Auth $auth — сервис для работы с аутентификацией.

3. Методы контроллеров
> Название метода контроллера указывается в маршруте.
> Параметры метода будут заполнены автоматически, если они зарегистрированы в контейнере.
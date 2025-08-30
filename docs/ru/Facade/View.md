# Фасад \Wordpress\ThemeHeadlessMvc\Facade\View

## Назначение
Фасад View предоставляет простой и удобный способ рендеринга шаблонов.
Он является обёрткой над контрактом `\Wordpress\ThemeHeadlessMvc\App\View\View` и позволяет выводить HTML-шаблоны с переданными данными, не обращаясь напрямую к контейнеру.

## Доступные методы
### 🔑 Основные методы (проброшены из AuthContract)
```php
View::render(string $template, array $data): string
```
> Рендерит указанный шаблон и возвращает HTML-строку.

**Параметры:**
- $template — имя или путь к шаблону;
- $data — массив данных, которые будут доступны внутри шаблона.

**Возвращает:**
- string — сгенерированный HTML-код.

## Пример использования
```php
<?php

use Wordpress\ThemeHeadlessMvc\Facade\View;

// Рендерим шаблон "profile.blade.php" с данными
$html = View::render('profile', [
    'name' => 'Иван',
    'email' => 'ivan@example.com',
]);

echo $html;
```
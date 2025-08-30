# Фасад \Wordpress\ThemeHeadlessMvc\Facade\Mail

## Назначение
Фасад Mail предоставляет простой интерфейс для отправки писем.
Он оборачивает контракт `\Wordpress\ThemeHeadlessMvc\App\Mail\Mail` и позволяет вызывать отправку писем статически, не заботясь о том, какой именно драйвер используется внутри (например, стандартный wp_mail, SMTP-драйвер и т. д.).

## Доступные методы
### 🔑 Основные методы (проброшены из MailContract)
```php
Mail::send(string $title, string $description, string $email)
```
> Отправляет письмо указанному получателю.

**Параметры:**
- $title — тема письма;
- $description — тело письма (текст/HTML);
- $email — email получателя.

**Исключения:**
- **MailException**
    - выбрасывается, если не установлен или не активирован плагин WP Mail SMTP;
    - выбрасывается при ошибке в отправке письма (wp_mail вернул false).

## Пример использования
```php
<?php
use Wordpress\ThemeHeadlessMvc\Facade\Mail;
use Wordpress\ThemeHeadlessMvc\App\Mail\Exception\MailException;

try {
    Mail::send(
        'Добро пожаловать!',
        'Спасибо за регистрацию на нашем сайте.',
        'user@example.com'
    );

    echo "Письмо успешно отправлено!";
} catch (MailException $e) {
    echo "Ошибка: " . $e->getMessage();
}
```
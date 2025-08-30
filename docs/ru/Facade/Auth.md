# Фасад \Wordpress\ThemeHeadlessMvc\Facade\Auth

## Назначение
Фасад Auth предоставляет удобный статический интерфейс для работы с системой авторизации.
Он является «обёрткой» над контрактом `\Wordpress\ThemeHeadlessMvc\Auth\Driver\Auth` и позволяет вызывать методы авторизации без необходимости напрямую обращаться к контейнеру.

## Доступные методы
### 🔑 Основные методы (проброшены из AuthContract)
```php
Auth::login(string $login, string $password): void
```
> Авторизует пользователя по логину и паролю.

```php
Auth::register(string $username, string $email, string $password): void
```
> Регистрирует нового пользователя.

```php
Auth::logout(): void
```
> Завершает текущую пользовательскую сессию.

```php
Auth::resetPassword(WP_User $user, string $newPass): void
```
> Сбрасывает пароль указанного пользователя.

```php
Auth::isLogin(): WP_User|null
```
> Проверяет, авторизован ли пользователь.
> Возвращает объект WP_User при успешной авторизации или null.

### ⚡ Дополнительный метод
```php
Auth::checkLogin(): bool
```
> Упрощённая проверка авторизации.
**Возвращает:**
- true, если пользователь авторизован,
- false, если нет или при возникновении ошибки.
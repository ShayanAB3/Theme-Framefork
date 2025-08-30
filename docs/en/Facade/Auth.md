# Facade `\Wordpress\ThemeHeadlessMvc\Facade\Auth`
## Purpose
The **Auth** facade provides a convenient static interface for working with the authentication system.  
It serves as a "wrapper" around the contract `\Wordpress\ThemeHeadlessMvc\Auth\Driver\Auth` and allows you to call authentication methods without directly accessing the container.

## Available Methods
### 🔑 Core methods (forwarded from `AuthContract`)
```php
Auth::login(string $login, string $password): void
```
> Authenticates a user by login and password.

```php
Auth::register(string $username, string $email, string $password): void
```
> Registers a new user.

```php
Auth::logout(): void
```
> Ends the current user session.

```php
Auth::resetPassword(WP_User $user, string $newPass): void
```
> Resets the password for the specified user.

```php
Auth::isLogin(): WP_User|null
```

> Checks if the user is logged in.
> Returns a `WP_User` object if the user is authenticated, or `null` otherwise.

### ⚡ Additional method
```php
Auth::checkLogin(): bool
```

> Simplified login check.
**Returns:**
* `true` if the user is logged in,
* `false` if not, or if an error occurs.

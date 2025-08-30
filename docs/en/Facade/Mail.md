# Facade `\Wordpress\ThemeHeadlessMvc\Facade\Mail`

## Purpose
The **Mail** facade provides a simple interface for sending emails.  
It wraps the contract `\Wordpress\ThemeHeadlessMvc\App\Mail\Mail` and allows sending emails statically, without worrying about which driver is used internally (e.g., default `wp_mail`, SMTP driver, etc.).

---

## Available Methods
### 🔑 Core methods (forwarded from `MailContract`)
```php
Mail::send(string $title, string $description, string $email)
```

> Sends an email to the specified recipient.

**Parameters:**

* `$title` — email subject;
* `$description` — email body (text/HTML);
* `$email` — recipient’s email address.

**Exceptions:**

* **MailException**

  * Thrown if the WP Mail SMTP plugin is not installed or not active;
  * Thrown if email sending fails (`wp_mail` returned `false`).

---

## Usage Example

```php
<?php
use Wordpress\ThemeHeadlessMvc\Facade\Mail;
use Wordpress\ThemeHeadlessMvc\App\Mail\Exception\MailException;

try {
    Mail::send(
        'Welcome!',
        'Thank you for registering on our website.',
        'user@example.com'
    );

    echo "Email sent successfully!";
} catch (MailException $e) {
    echo "Error: " . $e->getMessage();
}
```

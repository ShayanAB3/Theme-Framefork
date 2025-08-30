# Facade `\Wordpress\ThemeHeadlessMvc\Facade\LogFile`

## Purpose
The **LogFile** facade provides a convenient interface for writing logs to a file.  
It wraps the contract `\Wordpress\ThemeHeadlessMvc\App\Log\Log` and enables centralized application logging.  
The driver used is **RotatingFileHandler**, which automatically handles log rotation (separating logs by date).

---

## Note
The system implements the `Log` and `LogFile` classes, both built on top of the **Monolog** library, which is the standard for logging in PHP applications.  
Using Monolog allows flexible configuration of log levels, message formats, and output destinations (files, databases, external services).

- **Log** is responsible for centralized log management and provides a unified interface for message writing.  
- **LogFile** is specifically designed for maintaining local log files, simplifying error and event analysis.

This approach ensures easy maintenance, transparent event tracking, and scalable logging solutions.

---

## Available Methods
### 🔑 Core methods (forwarded from `LogContract`)

```php
LogFile::info(string $message)
LogFile::warning(string $message)
LogFile::error(string $message)
LogFile::success(string $message)
```

> Write a log message to a file with the corresponding severity level.

**Parameters:**

* `$message` — the text of the log event.

**Features:**

* Logs are stored in the directory `./storage/logs/`.
* Automatic file rotation (e.g., `wp-log-2025-08-17.log`).
* Messages are formatted with date, severity level, and context (file + line of call).

---

## Usage Example

```php
<?php
use Wordpress\ThemeHeadlessMvc\Facade\LogFile;

LogFile::info("Application started successfully");
LogFile::success("User registration completed successfully");
LogFile::warning("Disk space is running low");
LogFile::error("Database connection error");
```
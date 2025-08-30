
# Facade `\Wordpress\ThemeHeadlessMvc\Facade\Log`
## Purpose
The **Log** facade provides a convenient interface for writing logs.  
It wraps the contract `\Wordpress\ThemeHeadlessMvc\App\Log\Log` and allows the use of different drivers (e.g., console output or file logging).  
Thanks to the facade, logging methods can be called statically without worrying about which specific driver is registered in the container.


## Note
The system includes `Log` and `LogFile` classes, both built on top of the **Monolog** library, which is the de facto standard for logging in PHP applications.  
Using Monolog enables flexible configuration of logging levels, message formats, and output destinations (files, databases, external services).

- **Log** is responsible for centralized logging management and provides a unified interface for writing log messages.  
- **LogFile** is intended for maintaining local log files, simplifying error and event analysis.

This approach ensures easy system maintenance, transparent event tracking, and scalable logging solutions.

## Available Methods
### 🔑 Core methods (forwarded from `LogContract`)

```php
Log::info(string $message)
Log::error(string $message)
Log::warning(string $message)
Log::success(string $message)
```

> Write a log message with the corresponding severity level.

**Parameters:**

* `$message` — the log message text.

## Usage Example

```php
<?php
use Wordpress\ThemeHeadlessMvc\Facade\Log;

// Example: standard informational log
Log::info("Application started");

// Example: successful operation
Log::success("User successfully registered");

// Example: error log
Log::error("Database connection error");

// Example: warning
Log::warning("Deprecated API method in use");
```

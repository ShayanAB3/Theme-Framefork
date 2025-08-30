<?php

namespace Config;

class Config
{   
    #Database Config
    public static string $driver_db;
    public static string $host_db;
    public static string $name_db;
    public static string $user_db;
    public static string $pass_db;
    public static string $charset_db;
    public static string $collation_db;

    #View Jenssegers Blade Config
    public static string $path_view;
    public static string $path_view_cache;

    #JWT Config
    public static string $secret_key;

    public static function init(): void
    {   
        self::$driver_db = $_ENV['DRIVER_DB'] ?? '';
        self::$host_db = $_ENV['HOST_DB'] ?? '';
        self::$name_db = $_ENV['NAME_DB'] ?? '';
        self::$user_db = $_ENV['USER_DB'] ?? '';
        self::$pass_db = $_ENV['PASS_DB'] ?? '';
        self::$charset_db = $_ENV['CHARSET_DB'] ?? '';
        self::$collation_db = $_ENV['COLLATION_DB'] ?? '';

        self::$path_view = dirname(__DIR__, 1) . $_ENV['PATH_VIEW'] ?? '';
        self::$path_view_cache = dirname(__DIR__, 1) . $_ENV['PATH_VIEW_CACHE'] ?? '';

        self::$secret_key = $_ENV['JWT_SECRET_KEY'] ?? '';
    }
}

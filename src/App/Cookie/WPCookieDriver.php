<?php

namespace Wordpress\ThemeHeadlessMvc\App\Cookie;

class WPCookieDriver extends Cookie {
    /**
     * Получить значение cookie по ключу.
     * 
     * @param string $key    Имя cookie
     */
    public function get(string $key): ?string {
        return $_COOKIE[$key] ?? null;
    }

    /**
     * Установить cookie.
     * 
     * @param string $key    Имя cookie
     * @param string $value  Значение cookie
     * @param int    $ttl    Время жизни в секундах (по умолчанию 1 день)
     */
    public function set(string $key, string $value, int $ttl = 86400): bool {
        return setcookie($key, $value, time() + $ttl);
    }

    /**
     * Удалить cookie.
     * 
     * @param string $key    Имя cookie
     */
    public function delete(string $key): bool {
        // Чтобы удалить куку, её нужно переустановить с прошедшим временем
        return setcookie($key, '', time() - 3600);
    }
}
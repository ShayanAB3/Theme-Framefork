<?php

namespace Wordpress\ThemeHeadlessMvc\Env;

class Env{
    /**
     * Метод безопасного получения переменной окружения.
     * @param string $key Название переменной окружения.
     * @param mixed $default Значение по умолчанию, если переменная не найдена.
     * @return string
     */
    public static function getEnv(string $key, $default = ''): string
    {
        $value = getenv($key, true);
        if ($value === false) {
            $value = getenv($key);
        }
        return $value !== false ? $value : $default;
    }
}
<?php

namespace Wordpress\ThemeHeadlessMvc\App\Log;

class Color {
    public static function blue($text)    { return "\033[34m{$text}\033[0m"; }
    public static function yellow($text)  { return "\033[33m{$text}\033[0m"; }
    public static function red($text)     { return "\033[31m{$text}\033[0m"; }
    public static function green($text)   { return "\033[32m{$text}\033[0m"; }
    public static function gray($text)    { return "\033[90m{$text}\033[0m"; }
}
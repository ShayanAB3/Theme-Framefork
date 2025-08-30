<?php

namespace Wordpress\ThemeHeadlessMvc\Facade;

use Wordpress\ThemeHeadlessMvc\App\Log\Log as LogContract;

/**
 * Class Log
 *  
 * Для вывода состояние и поведение программы.
 * Facade for view status program.
 * 
 * @method static string info(string $title)
 * @method static string error(string $title)
 * @method static string success(string $title)
 * @method static string warning(string $title)
 * @method static string setContext(array $context)
 * @see LogContract
 */
class Log extends Facade{
    
}
<?php

namespace Wordpress\ThemeHeadlessMvc\Facade;

use Wordpress\ThemeHeadlessMvc\Facade\Facade;
use Wordpress\ThemeHeadlessMvc\App\Log\LogFile as LogFileContract;

/**
 * Class Log
 *  
 * Выводит состояние и поведение программы в файл. Логи находятся в `storage/logs/`
 * Displays the program's status and behavior in the file. Logs are located in `storage/logs/`
 * 
 * @method static string info(string $title)
 * @method static string error(string $title)
 * @method static string success(string $title)
 * @method static string warning(string $title)
 * @method static string setContext(array $context)
 * @see LogFileContract
 */
class LogFile extends Facade{

}
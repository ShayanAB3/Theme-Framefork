<?php

namespace Wordpress\ThemeHeadlessMvc\Facade;

use Wordpress\ThemeHeadlessMvc\App\Mail\Mail as MailContract;

/**
 * Class Mail
 *  
 * Фасад для отправки письма.
 * Facade for class send mail.
 * 
 * @method static string send(string $title, string $description, string $email)
 * @see MailContract
 */
class Mail extends Facade{

}
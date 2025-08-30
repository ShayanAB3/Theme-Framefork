<?php

namespace Wordpress\ThemeHeadlessMvc\Facade;

use Wordpress\ThemeHeadlessMvc\Auth\Driver\Auth as AuthContract;

/**
 * Class Auth
 *  
 * Фасад для класса авторизации.
 * Facade for class auth.
 * 
 * @method static void login(string $login,string $password)
 * @method void register(string $username,string $email,string $password)
 * @method void logout()
 * @method void resetPassword(WP_User $user,string $newPass)
 * @method WP_User isLogin()
 * @see AuthContract
 */
class Auth extends Facade{
    public static function checkLogin(): bool{
        try {
            return self::getInstance()->isLogin() !== null;
        } catch (\Throwable) {
            return false;
        }
    }
}
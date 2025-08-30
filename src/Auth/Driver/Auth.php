<?php

namespace Wordpress\ThemeHeadlessMvc\Auth\Driver;

use WP_User;

interface Auth{
    public function login(string $login, string $password);
    public function register(string $username, string $email, string $password);
    public function logout();
    public function resetPassword(WP_User $user,string $newPass);
    public function isLogin(): WP_User;
}
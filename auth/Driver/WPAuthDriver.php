<?php

namespace Auth\Driver;

use Wordpress\ThemeHeadlessMvc\Auth\Driver\Auth;
use Wordpress\ThemeHeadlessMvc\Auth\Exception\AuthException;
use WP_User;

class WPAuthDriver implements Auth{
    public function login(string $login, string $password){
        $creds = [
            'user_login'    => sanitize_text_field($login),
            'user_password' => $password,
            'remember'      => true,
        ];
        $result = wp_signon($creds, is_ssl());
        if (is_wp_error($result)) {
            throw new AuthException(403,$result->get_error_message());
        }
    }

    public function register(string $username, string $email, string $password){
        if (username_exists($username)) {
            throw new AuthException(403,"The username is already taken");
        }
        if (email_exists($email)) {
            throw new AuthException(403,"The email has already been registered");
        }
        $result = wp_create_user($username, $password, $email);
        if (is_wp_error($result)) {
            throw new AuthException(403,$result->get_error_message());
        }
    }

    public function isLogin() : WP_User{
        if(!is_user_logged_in()){
            throw new AuthException(403,"Your session is invalid or you are not logged in");
        }
        return wp_get_current_user();
    }

    public function logout(){
        if(!is_user_logged_in()){
           throw new AuthException(403,"You were not initially registered");
        }
        wp_logout();
    }

    public function resetPassword(WP_User $user, string $newPass){
        if($user == null){
           throw new AuthException(403,"The user was not found");
        }
        reset_password($user, $newPass);
    }
}
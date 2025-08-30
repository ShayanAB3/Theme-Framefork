<?php

namespace Auth\Driver;

use Auth\JWT\FireBaseJWT;
use Resource\Auth\JWTAuthLoginResource;
use Wordpress\ThemeHeadlessMvc\Auth\Driver\AuthDriver;
use Wordpress\ThemeHeadlessMvc\Auth\Exception\AuthException;
use WP_User;

class JWTAuthDriver implements AuthDriver{
    private FireBaseJWT $fireBaseJWT;
    public function __construct(){
        $this->fireBaseJWT = new FireBaseJWT();
    }

    public function login(string $login, string $password){
        $user = (array) wp_authenticate($login, $password);
        $token = $this->fireBaseJWT->generate((int) $user["data"]->ID);
        $result = (object)[
            "user" => $user,
            "token" => $token
        ];
        return JWTAuthLoginResource::collection($result);
    }

    public function register(string $username, string $email, string $password){
        if (username_exists($username)) {
            throw new AuthException(403,"Имя пользователя уже занято");
        }
        if (email_exists($email)) {
            throw new AuthException(403,"Email уже зарегистрирован");
        }
        $result = wp_create_user($username, $password, $email);
        if (is_wp_error($result)) {
            throw new AuthException(403,$result->get_error_message());
        }
    }

    public function isLogin() : WP_User{
        $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (!str_starts_with($auth, 'Bearer ')) {
           throw new AuthException(403, "Авторизация невозможна без токена");
        }
        $token = trim(substr($auth, 7));
        $user = $this->fireBaseJWT->validate($token);
        if($user == null){
            throw new AuthException(403,"Токен недействителен");
        }
        return $user;
    }

    public function logout(){
        if(!is_user_logged_in()){
           throw new AuthException(403,"Вы изначально не были зарегистрированы");
        }
        wp_logout();
    }

    public function resetPassword(WP_User $user, string $newPass){
        if($user == null){
           throw new AuthException(403,"Пользователь не найден");
        }
        reset_password($user, $new_pass);
    }
}
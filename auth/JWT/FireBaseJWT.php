<?php

namespace Auth\JWT;

use Config\Config;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Throwable;
use WP_User;

class FireBaseJWT{
    public int $issuedAt;
    public int $expire;
    public string $hash;

    private string $secretKey;

    public function __construct(int $expire = 3600, string $hash = 'HS256'){
        $this->issuedAt = time();
        $this->expire = $this->issuedAt + $expire;
        $this->hash = $hash;

        $this->secretKey = Config::$secret_key;
    }

    public function generate(int $user_id){
        $payload = [
            'iss' => get_site_url(),          // Кто выдал
            'iat'  => $this->issuedAt,        // Когда выдан
            'exp'  => $this->expire,          // Срок действия
            'sub'  => $user_id                // ID пользователя
        ];
        return JWT::encode($payload, $this->secretKey, $this->hash);
    }

    public function validate(string $token) : WP_User | null{
        try {
            $payload = JWT::decode($token, new Key($_ENV['JWT_SECRET'], 'HS256'));
            return get_user_by('ID', $payload->sub ?? 0) ?: null;
        } catch (Throwable) {
            return null;
        }
    }
}
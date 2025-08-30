<?php

namespace Resource\Auth;

use Wordpress\ThemeHeadlessMvc\Resource\Resource;

class JWTAuthLoginResource extends Resource{
    public function toArray(object $post): array{
        return [
            'token' => $post->token,
            'user_id' => $post->user['data']->ID,
            'email' => $post->user['data']->user_email,
            'name' => $post->user['data']->display_name,
        ];
    }
}
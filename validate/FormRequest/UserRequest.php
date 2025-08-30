<?php

namespace Validate\FormRequest;

use Wordpress\ThemeHeadlessMvc\Validate\FormRequest\FormRequest;

class UserRequest extends FormRequest{
    public function rules(): array{
        return [
            "login" => ['required' => true]
        ];
    }
}
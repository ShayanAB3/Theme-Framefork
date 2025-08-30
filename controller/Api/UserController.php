<?php

namespace Controller\Api;

use Validate\FormRequest\UserRequest;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;

class UserController extends Controller{
    public function index(UserRequest $request){
        return $request->getParams();
    }
}
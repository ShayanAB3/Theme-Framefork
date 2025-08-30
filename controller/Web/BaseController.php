<?php

namespace Controller\Web;

use Validate\FormRequest\Request;
use Validate\FormRequest\UserRequest;
use Wordpress\ThemeHeadlessMvc\Controller\Controller;
use Wordpress\ThemeHeadlessMvc\Facade\View;

class BaseController extends Controller{
    public function index(Request $request){
        return View::render("web.index", []);
    }

    public function user(UserRequest $request){
        return View::render("web.user", ["user_name" => "Shayan"]);
    }
}
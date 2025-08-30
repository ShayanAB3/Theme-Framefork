<?php

namespace Wordpress\ThemeHeadlessMvc\Controller;

use Validate\FormRequest\Auth\RegisterRequest;
use Validate\FormRequest\Auth\ResetPasswordRequest;
use Validate\FormRequest\Request;

interface AuthController{
    /**
     *  @param WP_REST_Request $request;
     */
    public function register(RegisterRequest $request);
    /**
     *  @param WP_REST_Request $request;
     */
    public function logout(Request $request);
    /**
     *  @param WP_REST_Request $request;
     */
    public function resetPassword(ResetPasswordRequest $request);
    /**
     *  @param WP_REST_Request $request;
     */
    public function refresh(Request $request);
}
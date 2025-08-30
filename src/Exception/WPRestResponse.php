<?php

namespace Wordpress\ThemeHeadlessMvc\Exception;

use WP_REST_Response;

class WPRestResponse{
    public static function response(array $response, int $statusCode){
        $response = new WP_REST_Response($response);
        $response->set_status($statusCode);
        return $response;
    }
}
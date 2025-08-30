<?php

namespace Wordpress\ThemeHeadlessMvc\App\View;

use Config\Config;
use Jenssegers\Blade\Blade;

class BladeViewDriver extends View{
    public function render(string $template,array $data): string{
        $views = Config::$path_view;
        $cache = Config::$path_view_cache;

        if (!file_exists($cache)) {
            mkdir($cache, 0777, true);
        }

        $blade = new Blade($views, $cache);
        return $blade->render($template,$data);
    }
}
<?php

namespace Action;

use Closure;
use Wordpress\ThemeHeadlessMvc\Action\Action;

class WPEnqueueScripts extends Action{
    public string $name = "wp_enqueue_scripts";
    protected function handle(): Closure{
        return function(){
            // CSS
            wp_enqueue_style(
                'theme-style',
                get_stylesheet_directory_uri() . '/assets/css/style.css',
                [],
                filemtime(get_stylesheet_directory() . '/assets/css/style.css') // autoload
            );
            // JS
            wp_enqueue_script(
                'theme-script',
                get_stylesheet_directory_uri() . '/assets/js/app.js',
                [],
                filemtime(get_stylesheet_directory() . '/assets/js/app.js'),
                true // connect before </body>
            );
        };
    }
}
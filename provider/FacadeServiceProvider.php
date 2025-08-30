<?php

namespace Provider;

class FacadeServiceProvider{
    public array $bindings = [
        \Wordpress\ThemeHeadlessMvc\Facade\Auth::class =>\Wordpress\ThemeHeadlessMvc\Auth\Driver\Auth::class,
        \Wordpress\ThemeHeadlessMvc\Facade\View::class => \Wordpress\ThemeHeadlessMvc\App\View\View::class,
        \Wordpress\ThemeHeadlessMvc\Facade\Mail::class =>  \Wordpress\ThemeHeadlessMvc\App\Mail\Mail::class,
        \Wordpress\ThemeHeadlessMvc\Facade\Log::class => \Wordpress\ThemeHeadlessMvc\App\Log\Log::class,
        \Wordpress\ThemeHeadlessMvc\Facade\LogFile::class => \Wordpress\ThemeHeadlessMvc\App\Log\LogFile::class,
    ];
}
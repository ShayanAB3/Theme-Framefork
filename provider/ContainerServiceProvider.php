<?php

namespace Provider;

use Auth\Driver\WPAuthDriver;
use Monolog\Formatter\LineFormatter;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Handler\StreamHandler;
use Wordpress\ThemeHeadlessMvc\App\Cookie\Cookie;
use Wordpress\ThemeHeadlessMvc\App\Cookie\WPCookieDriver;
use Wordpress\ThemeHeadlessMvc\App\File\File;
use Wordpress\ThemeHeadlessMvc\App\File\WPFileDriver;
use Wordpress\ThemeHeadlessMvc\App\Log\Color;
use Wordpress\ThemeHeadlessMvc\App\Log\Log;
use Wordpress\ThemeHeadlessMvc\App\Log\LogFile;
use Wordpress\ThemeHeadlessMvc\App\Log\WPLogDriver;
use Wordpress\ThemeHeadlessMvc\App\Mail\Mail;
use Wordpress\ThemeHeadlessMvc\App\View\View;

use Wordpress\ThemeHeadlessMvc\Auth\Driver\Auth;

use Wordpress\ThemeHeadlessMvc\App\Mail\WPSMTPDriver;
use Wordpress\ThemeHeadlessMvc\App\View\BladeViewDriver;
use Wordpress\ThemeHeadlessMvc\Container\Container;

class ContainerServiceProvider {
    private Container $container;

    public function __construct(){
        $this->container = new Container();
    }

    public function init() {
        /**
         * Example:
         * $this->container->bind(MailDriver::class, fn() => new WPSMTPDriver());
         */
        $this->container->bind(Auth::class,function(Container $container, string $class){
            return new WPAuthDriver();
        });

        $this->container->bind(Mail::class, function(Container $container, string $class){
            return new WPSMTPDriver();
        });

        $this->container->bind(View::class,function(Container $container, string $class){
            return new BladeViewDriver();
        });
        $this->container->bind(File::class,function(Container $container, string $class){
            return new WPFileDriver();
        });
        
        $this->container->bind(Cookie::class,function(Container $container, string $class){
            return new WPCookieDriver();
        });

        $this->container->bind(Log::class, function(Container $container, string $class){
            $handler = new StreamHandler('php://stdout');
            return new WPLogDriver($handler);
        });

        $this->container->bind(LogFile::class, function(Container $container, string $class){
            $handler = new RotatingFileHandler('./storage/logs/wp-log.log');
            return new WPLogDriver($handler);
        });
    }

    public function run() {
        Container::setInstance($this->container);
        $this->init();
        return $this->container;
    }
}

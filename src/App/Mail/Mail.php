<?php

namespace Wordpress\ThemeHeadlessMvc\App\Mail;

abstract class Mail{
    abstract public function send(string $title, string $description,string $to);
}
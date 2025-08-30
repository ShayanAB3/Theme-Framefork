<?php

namespace Wordpress\ThemeHeadlessMvc\App\Mail;

use Wordpress\ThemeHeadlessMvc\App\Mail\Exception\MailException;

class WPSMTPDriver extends Mail{
    private function checkWPMailSMTP(){
        if (!is_plugin_active('wp-mail-smtp/wp_mail_smtp.php')) {
            throw new MailException(500,"To use email services, install the WP Mail SMTP plugin");
        }
    }
    public function send(string $title, string $description,string $to){
        $this->checkWPMailSMTP();
        $sent = wp_mail($to,$title,$description);
        if(!$sent){
            throw new MailException(500,"An error occurred when sending the email");
        }
    }
}
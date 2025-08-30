<?php

namespace Wordpress\ThemeHeadlessMvc\App\File;

use Wordpress\ThemeHeadlessMvc\App\File\Exception\WPFileException;

class WPFileDriver extends File{
    private array $overrides;
    public function __construct(array $overrides = ['test_form' => false ]){
        $this->overrides = $overrides;
        $this->checkIncludeFile();
    }

    private function checkIncludeFile(){
        if(!function_exists('wp_handle_upload')){
            throw new WPFileException(500,'Ошибка: Не удалось подключить file.php. Убедитесь, что путь ABSPATH корректен и файл существует');
        }
    }

    public function upload($file){
        $movefile = wp_handle_upload($file, $this->overrides);
        if(isset($movefile["error"])){
            throw new WPFileException(500,"Загрузка файла завершилось не удачей");
        }
        return $movefile;
    }
}
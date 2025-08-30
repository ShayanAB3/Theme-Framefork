<?php

namespace Wordpress\ThemeHeadlessMvc\Resource;

abstract class Resource {
    abstract public function toArray(object $post): array ;

    public static function collection(array | object $posts): array {
        $instance = new static();
        if(is_object($posts)) return $instance->toArray($posts);
        
        return array_map(function($post) use($instance){
            if(is_object($post)) return $instance->toArray($post);
            if(is_array($post)){
                $post = (object)$post;
                return $instance->toArray($post);   
            }
        }, $posts);
    }
}

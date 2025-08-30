<?php

namespace Wordpress\ThemeHeadlessMvc\Controller;

use WP_REST_Request;

interface ApiController{
    /**
     * 	Получить список записей
     *  @param WP_REST_Request $request;
     */
    public function index($request);
    /**
     * Получить одну запись по ID
     */
    public function show(int $id);
    /**
     * Создать новую запись
     * @param WP_REST_Request $request;
     */
    public function store($request);
    /**
     * 	Обновить запись
     */
    public function update(int $id);
    /**
     * Удалит запись
     */
    public function delete(int $id);
}
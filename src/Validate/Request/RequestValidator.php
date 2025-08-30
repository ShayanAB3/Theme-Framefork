<?php

namespace Wordpress\ThemeHeadlessMvc\Validate\Request;

interface RequestValidator{
    public function index(): array;
    public function show(): array;
    public function store(): array;
    public function update(): array;
    public function delete(): array;
}
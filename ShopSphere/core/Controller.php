<?php
namespace Core;
class Controller {
    protected function view(string $name, array $data = []): void {
        extract($data);
        require dirname(__DIR__) . '/app/views/' . $name . '.php';
    }
    protected function redirect(string $path): never {
        header('Location: ' . $path); exit;
    }
}
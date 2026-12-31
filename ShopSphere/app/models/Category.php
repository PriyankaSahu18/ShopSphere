<?php
namespace App\Models;
use Core\Database;
class Category {
    public static function all(): array { return Database::connection()->query("SELECT * FROM categories ORDER BY name")->fetchAll(); }
}
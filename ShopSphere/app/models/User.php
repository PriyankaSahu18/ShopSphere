<?php
namespace App\Models;
use Core\Database;
class User {
    public static function findByEmail(string $email): ?array {
        $s=Database::connection()->prepare("SELECT * FROM users WHERE email=?"); $s->execute([$email]); return $s->fetch() ?: null;
    }
    public static function create(string $name,string $email,string $password): void {
        $s=Database::connection()->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'customer')");
        $s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
    }
}
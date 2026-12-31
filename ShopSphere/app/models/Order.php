<?php
namespace App\Models;
use Core\Database;
class Order {
    public static function forUser(int $userId): array {
        $s=Database::connection()->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY id DESC"); $s->execute([$userId]); return $s->fetchAll();
    }
    public static function all(): array { return Database::connection()->query("SELECT o.*,u.name customer_name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC")->fetchAll(); }
    public static function items(int $id): array {
        $s=Database::connection()->prepare("SELECT * FROM order_items WHERE order_id=?"); $s->execute([$id]); return $s->fetchAll();
    }
}
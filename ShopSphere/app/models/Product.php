<?php
namespace App\Models;
use Core\Database;
class Product {
    public static function all(string $search = ''): array {
        $db = Database::connection();
        if ($search !== '') {
            $stmt = $db->prepare("SELECT p.*, c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.name LIKE ? OR p.description LIKE ? ORDER BY p.id DESC");
            $term = "%$search%"; $stmt->execute([$term, $term]); return $stmt->fetchAll();
        }
        return $db->query("SELECT p.*, c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC")->fetchAll();
    }
    public static function find(int $id): ?array {
        $stmt = Database::connection()->prepare("SELECT p.*, c.name category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=?");
        $stmt->execute([$id]); return $stmt->fetch() ?: null;
    }
    public static function create(array $d): void {
        $s=Database::connection()->prepare("INSERT INTO products(category_id,name,description,price,stock,image) VALUES(?,?,?,?,?,?)");
        $s->execute([$d['category_id'] ?: null,$d['name'],$d['description'],$d['price'],$d['stock'],$d['image']]);
    }
    public static function update(int $id,array $d): void {
        $s=Database::connection()->prepare("UPDATE products SET category_id=?,name=?,description=?,price=?,stock=?,image=? WHERE id=?");
        $s->execute([$d['category_id'] ?: null,$d['name'],$d['description'],$d['price'],$d['stock'],$d['image'],$id]);
    }
    public static function delete(int $id): void {
        $s=Database::connection()->prepare("DELETE FROM products WHERE id=?"); $s->execute([$id]);
    }
}
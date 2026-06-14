<?php
require_once __DIR__ . '/../classes/Database.php';
if (!class_exists('Cart')) {
    class Cart {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    private function getUserId() {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }
        return $_SESSION['user_id'];
    }

    public function add($product_id, $quantity = 1) {
        $user_id = $this->getUserId();
        if (!$user_id) {
            return false;
        }

        $sql = "SELECT id, quantity FROM cart_items WHERE user_id = :user_id AND product_id = :product_id LIMIT 1";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute([':user_id' => $user_id, ':product_id' => $product_id]);
        $existing = $stmt->fetch();

        if ($existing) {
            $sql = "UPDATE cart_items SET quantity = :quantity WHERE id = :id";
            $stmt = $this->db->getConnection()->prepare($sql);
            return $stmt->execute([
                ':quantity' => $existing['quantity'] + $quantity,
                ':id' => $existing['id']
            ]);
        } else {
            $sql = "INSERT INTO cart_items (user_id, product_id, quantity) VALUES (:user_id, :product_id, :quantity)";
            $stmt = $this->db->getConnection()->prepare($sql);
            return $stmt->execute([
                ':user_id' => $user_id,
                ':product_id' => $product_id,
                ':quantity' => $quantity
            ]);
        }
    }

    public function update($product_id, $quantity) {
        $user_id = $this->getUserId();
        if (!$user_id) return false;

        if ($quantity <= 0) {
            return $this->remove($product_id);
        }

        $sql = "UPDATE cart_items SET quantity = :quantity WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([
            ':quantity' => $quantity,
            ':user_id' => $user_id,
            ':product_id' => $product_id
        ]);
    }

    public function remove($product_id) {
        $user_id = $this->getUserId();
        if (!$user_id) return false;

        $sql = "DELETE FROM cart_items WHERE user_id = :user_id AND product_id = :product_id";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([':user_id' => $user_id, ':product_id' => $product_id]);
    }

    public function clear() {
        $user_id = $this->getUserId();
        if (!$user_id) return false;

        $sql = "DELETE FROM cart_items WHERE user_id = :user_id";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([':user_id' => $user_id]);
    }

    public function getItems() {
        $user_id = $this->getUserId();
        if (!$user_id) return [];

        $sql = "SELECT ci.*, p.name, p.price, p.image, p.stock, (ci.quantity * p.price) as subtotal 
                FROM cart_items ci 
                JOIN products p ON ci.product_id = p.id 
                WHERE ci.user_id = :user_id AND p.active = 1
                ORDER BY ci.created_at DESC";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchAll();
    }

    public function getCount() {
        $user_id = $this->getUserId();
        if (!$user_id) return 0;

        $sql = "SELECT SUM(quantity) as total FROM cart_items WHERE user_id = :user_id";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }

    public function getTotal() {
        $items = $this->getItems();
        $total = 0;
        foreach ($items as $item) {
            $total += (float)$item['subtotal'];
        }
        return $total;
    }
}
}
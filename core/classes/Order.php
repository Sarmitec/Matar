<?php
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/Inventory.php';

class Order {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    private function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    public function create($shipping_address, $phone, $notes = null, $cart_items) {
        $user_id = $this->getUserId();
        if (!$user_id) return false;

        $order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
        $total = 0;

        foreach ($cart_items as $item) {
            $total += (float)$item['subtotal'];
        }

        $sql = "INSERT INTO orders (user_id, order_number, total, status, shipping_address, phone, notes) 
                VALUES (:user_id, :order_number, :total, 'pending', :shipping_address, :phone, :notes)";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':order_number' => $order_number,
            ':total' => $total,
            ':shipping_address' => $shipping_address,
            ':phone' => $phone,
            ':notes' => $notes
        ]);
        $order_id = $this->db->lastInsertId();

        $inventory = new Inventory();

        foreach ($cart_items as $item) {
            $sql = "INSERT INTO order_items (order_id, product_id, product_name, price, quantity) 
                    VALUES (:order_id, :product_id, :product_name, :price, :quantity)";
            $stmt = $this->db->getConnection()->prepare($sql);
            $stmt->execute([
                ':order_id' => $order_id,
                ':product_id' => $item['product_id'],
                ':product_name' => $item['name'],
                ':price' => $item['price'],
                ':quantity' => $item['quantity']
            ]);

            $inventory->create(
                $item['product_id'],
                'sale',
                -$item['quantity'],
                'order_item',
                $order_id,
                'بيع - طلب ' . $order_number
            );
        }

        return $order_id;
    }

    public function getByUser($user_id, $limit = 20, $offset = 0) {
        $sql = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchAll();
    }

    public function getById($id, $user_id = null) {
        $sql = "SELECT o.*, oi.product_name, oi.price, oi.quantity, oi.product_id, p.image 
                FROM orders o 
                LEFT JOIN order_items oi ON o.id = oi.order_id 
                LEFT JOIN products p ON oi.product_id = p.id
                WHERE o.id = :id";
        $params = [':id' => $id];
        if ($user_id !== null) {
            $sql .= " AND o.user_id = :user_id";
            $params[':user_id'] = $user_id;
        }
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getAll($limit = 50, $offset = 0) {
        $sql = "SELECT o.*, u.username, u.store_name FROM orders o 
                JOIN users u ON o.user_id = u.id 
                ORDER BY o.created_at DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status) {
        $sql = "UPDATE orders SET status = :status WHERE id = :id";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }
}

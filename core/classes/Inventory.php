<?php
require_once __DIR__ . '/../classes/Database.php';

class Inventory {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create(
        $product_id,
        $type,
        $quantity,
        $reference_type = null,
        $reference_id = null,
        $notes = null
    ) {
        $product_id = (int)$product_id;
        $quantity = (int)$quantity;
        $created_by = $_SESSION['user_id'] ?? null;

        if ($product_id <= 0) {
            return false;
        }

        $sql = "SELECT stock FROM products WHERE id = :id";
        $product = $this->db->getConnection()->prepare($sql);
        $product->execute([':id' => $product_id]);
        $current = $product->fetch();

        if (!$current) {
            return false;
        }

        $before = (int)$current['stock'];
        $after = max(0, $before + $quantity);
        $finalQuantity = $after - $before;

        $this->db->getConnection()->beginTransaction();

        try {
            $this->db->getConnection()->prepare("UPDATE products SET stock = :stock WHERE id = :id")
                ->execute([':stock' => $after, ':id' => $product_id]);

            $this->db->getConnection()->prepare("
                INSERT INTO inventory_log
                (product_id, type, quantity, stock_before, stock_after, reference_type, reference_id, notes, created_by)
                VALUES
                (:product_id, :type, :quantity, :stock_before, :stock_after, :reference_type, :reference_id, :notes, :created_by)
            ")->execute([
                'product_id' => $product_id,
                'type' => $type,
                'quantity' => $finalQuantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'reference_type' => $reference_type,
                'reference_id' => $reference_id,
                'notes' => $notes,
                'created_by' => $created_by,
            ]);

            $this->db->getConnection()->commit();
            return [
                'success' => true,
                'before' => $before,
                'after' => $after,
                'quantity' => $finalQuantity,
            ];
        } catch (Throwable $e) {
            $this->db->getConnection()->rollBack();
            return false;
        }
    }

    public function getLowStockProducts(int $minStock = null, int $limit = 50) {
        $threshold = (int)($minStock ?? 10);
        $sql = "SELECT p.*, c.name as category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.active = 1
                AND p.stock <= p.min_stock_threshold
                ORDER BY p.stock ASC
                LIMIT :limit";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOutOfStockProducts(int $limit = 50) {
        $sql = "SELECT p.*, c.name as category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.active = 1
                AND p.stock = 0
                ORDER BY p.created_at DESC
                LIMIT :limit";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getInventorySummary() {
        $sql = "SELECT
                    COUNT(*) as total_products,
                    SUM(CASE WHEN stock = 0 THEN 1 ELSE 0 END) as out_of_stock,
                    SUM(CASE WHEN stock <= min_stock_threshold AND stock > 0 THEN 1 ELSE 0 END) as low_stock,
                    SUM(CASE WHEN stock > min_stock_threshold THEN 1 ELSE 0 END) as healthy,
                    SUM(stock * price) as total_value
                FROM products
                WHERE active = 1";
        return $this->db->getConnection()->query($sql)->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function getInventoryLog(int $productId = null, string $type = null, int $limit = 50, int $offset = 0) {
        $sql = "SELECT il.*, p.name as product_name, p.image as product_image, u.username as operator
                FROM inventory_log il
                LEFT JOIN products p ON il.product_id = p.id
                LEFT JOIN users u ON il.created_by = u.id
                WHERE 1=1";
        $params = [];

        if ($productId !== null) {
            $sql .= " AND il.product_id = :pid";
            $params[':pid'] = $productId;
        }
        if ($type !== null) {
            $sql .= " AND il.type = :type";
            $params[':type'] = $type;
        }

        $sql .= " ORDER BY il.created_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->getConnection()->prepare($sql);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecentMovements(int $limit = 20) {
        return $this->getInventoryLog(null, null, $limit);
    }

    public function getTopRestockProducts(int $limit = 10) {
        $sql = "SELECT p.id, p.name, p.stock, p.min_stock_threshold, c.name as category_name, p.image
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.active = 1
                ORDER BY p.stock ASC
                LIMIT :limit";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateThreshold(int $productId, int $threshold) {
        $sql = "UPDATE products SET min_stock_threshold = :t WHERE id = :id";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([':t' => $threshold, ':id' => $productId]);
    }
}

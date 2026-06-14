<?php
require_once __DIR__ . '/../classes/Database.php';
if (!class_exists('Product')) {
    class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($limit = 50, $offset = 0, $category_id = null, $featured = false) {
        $sql = "SELECT p.*, c.name as category_name FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.active = 1";
        $params = [];

        if ($category_id !== null) {
            $sql .= " AND p.category_id = :category_id";
            $params[':category_id'] = $category_id;
        }

        if ($featured) {
            $sql .= " AND p.featured = 1";
        }

        $sql .= " ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->db->getConnection()->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT p.*, c.name as category_name FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = :id AND p.active = 1 LIMIT 1";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getBySlug($slug) {
        $sql = "SELECT p.*, c.name as category_name FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.slug = :slug AND p.active = 1 LIMIT 1";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        return $stmt->fetch();
    }

    public function getFeatured($limit = 8) {
        return $this->getAll($limit, 0, null, true);
    }

    public function search($query) {
        $sql = "SELECT p.*, c.name as category_name FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.active = 1 AND (p.name LIKE :query OR p.description LIKE :query)
                ORDER BY p.created_at DESC";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute([':query' => "%{$query}%"]);
        return $stmt->fetchAll();
    }

    public function count($category_id = null) {
        $sql = "SELECT COUNT(*) as total FROM products WHERE active = 1";
        $params = [];
        if ($category_id !== null) {
            $sql .= " AND category_id = :category_id";
            $params[':category_id'] = $category_id;
        }
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return (int)$row['total'];
    }

    public function create($data) {
        $sql = "INSERT INTO products (name, slug, description, price, stock, category_id, image, featured, active) 
                VALUES (:name, :slug, :description, :price, :stock, :category_id, :image, :featured, :active)";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([
            ':name' => $data['name'],
            ':slug' => $data['slug'],
            ':description' => $data['description'] ?? null,
            ':price' => $data['price'],
            ':stock' => $data['stock'],
            ':category_id' => $data['category_id'] ?? null,
            ':image' => $data['image'] ?? null,
            ':featured' => $data['featured'] ?? 0,
            ':active' => $data['active'] ?? 1
        ]);
    }

    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        $allowed = ['name','slug','description','price','stock','category_id','image','featured','active'];
        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $fields[] = "`$field` = :$field";
                $params[":$field"] = $data[$field];
            }
        }
        if (empty($fields)) return false;
        $sql = "UPDATE products SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function getAllCategories() {
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
}
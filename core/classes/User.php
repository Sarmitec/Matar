<?php
require_once __DIR__ . '/../classes/Database.php';
if (!class_exists('User')) {
    class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function register($data) {
        $sql = "INSERT INTO users (username, email, password, role, store_name, phone, address) 
                VALUES (:username, :email, :password, :role, :store_name, :phone, :address)";
        $stmt = $this->db->getConnection()->prepare($sql);
        return $stmt->execute([
            ':username' => $data['username'],
            ':email' => $data['email'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':role' => $data['role'] ?? 'customer',
            ':store_name' => $data['store_name'] ?? null,
            ':phone' => $data['phone'] ?? null,
            ':address' => $data['address'] ?? null,
        ]);
    }

    public function login($email, $password) {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function getById($id) {
        $sql = "SELECT id, username, email, role, store_name, phone, address, created_at FROM users WHERE id = :id";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    public function isStore() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'store';
    }

    public function isCustomer() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'customer';
    }

    public function getAll($limit = 100, $offset = 0) {
        $sql = "SELECT id, username, email, role, store_name, phone, address, created_at FROM users ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll() {
        $sql = "SELECT COUNT(*) FROM users";
        $stmt = $this->db->getConnection()->query($sql);
        return (int)$stmt->fetchColumn();
    }
}}
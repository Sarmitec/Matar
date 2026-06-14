<?php
require_once __DIR__ . '/../core/init.php';

header('Content-Type: application/json');

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$category_id = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int)$_GET['category_id'] : null;

if ($query === '' && $category_id === null) {
    echo json_encode(['results' => []]);
    exit();
}

$sql = "SELECT p.id, p.name, p.price, p.stock, p.featured, c.name as category_name, p.image
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.active = 1";
$params = [];

if ($query !== '') {
    $sql .= " AND (p.name LIKE :q OR p.description LIKE :q)";
    $params[':q'] = "%{$query}%";
}

if ($category_id !== null) {
    $sql .= " AND p.category_id = :category_id";
    $params[':category_id'] = $category_id;
}

$sql .= " ORDER BY p.created_at DESC LIMIT 20";

$stmt = $db->getConnection()->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$results = [];
foreach ($products as $p) {
    $results[] = [
        'id' => (int)$p['id'],
        'name' => $p['name'],
        'price' => number_format((float)$p['price'], 2),
        'currency' => 'ل.س جديدة',
        'stock' => (int)$p['stock'],
        'featured' => (bool)$p['featured'],
        'category_name' => $p['category_name'] ?? null,
        'image' => $p['image'] ?? null
    ];
}

echo json_encode(['results' => $results]);

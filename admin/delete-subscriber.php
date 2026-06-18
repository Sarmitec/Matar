<?php
require_once __DIR__ . '/../core/init.php';
require_once __DIR__ . '/admin-auth.php';

if (!isLoggedIn() || !$userModel->isAdmin()) {
    redirect($baseUrl . 'login.php');
}

if (!isset($_GET['id'])) {
    redirect($baseUrl . 'admin/subscribers.php');
}

$id = (int)$_GET['id'];

$db = Database::getInstance();
$stmt = $db->getConnection()->prepare("SELECT id FROM users WHERE id = :id");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();

if (!$user) {
    flash('error', 'المشترك غير موجود');
    redirect($baseUrl . 'admin/subscribers.php');
}

$stmt = $db->getConnection()->prepare("DELETE FROM users WHERE id = :id");
if ($stmt->execute([':id' => $id])) {
    flash('success', 'تم حذف المشترك بنجاح');
} else {
    flash('error', 'حدث خطأ أثناء الحذف');
}

redirect($baseUrl . 'admin/subscribers.php');
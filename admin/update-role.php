<?php
require_once __DIR__ . '/../core/init.php';
require_once __DIR__ . '/admin-auth.php';

if (!isLoggedIn() || !$userModel->isAdmin()) {
    redirect($baseUrl . 'login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['role'], $_POST['csrf_token'])) {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        flash('error', 'رمز الأمان غير صالح');
        redirect($baseUrl . 'admin/subscribers.php');
    }
    
    $userId = (int)$_POST['user_id'];
    $newRole = $_POST['role'];
    
    $validRoles = ['admin', 'store', 'customer'];
    if (!in_array($newRole, $validRoles)) {
        flash('error', 'نوع الحساب غير صالح');
        redirect($baseUrl . 'admin/subscribers.php');
    }
    
    $db = Database::getInstance();
    $sql = "UPDATE users SET role = :role WHERE id = :id";
    $stmt = $db->getConnection()->prepare($sql);
    if ($stmt->execute([':role' => $newRole, ':id' => $userId])) {
        flash('success', 'تم تحديث دور المشترك بنجاح');
    } else {
        flash('error', 'فشل تحديث دور المشترك');
    }
}

redirect($baseUrl . 'admin/subscribers.php');
    }
    
    $db = Database::getInstance();
    $sql = "UPDATE users SET role = :role WHERE id = :id";
    $stmt = $db->getConnection()->prepare($sql);
    if ($stmt->execute([':role' => $newRole, ':id' => $userId])) {
        flash('success', 'تم تحديث دور المشترك بنجاح');
    } else {
        setFlash('error', 'فشل تحديث دور المشترك');
    }
}

redirect($baseUrl . 'admin/subscribers.php');
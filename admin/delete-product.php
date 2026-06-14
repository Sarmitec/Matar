<?php
require_once __DIR__ . '/../core/init.php';
require_once __DIR__ . '/admin-auth.php';

if (!isset($_GET['id'])) {
    redirect($baseUrl . 'admin/dashboard.php');
}

$id = (int)$_GET['id'];
$productModel = new Product();
$product = $productModel->getById($id);

if (!$product) {
    flash('error', 'المنتج غير موجود');
    redirect($baseUrl . 'admin/dashboard.php');
}

if ($productModel->delete($id)) {
    if ($product['image']) {
        @unlink(__DIR__ . '/../uploads/products/' . $product['image']);
    }
    flash('success', 'تم حذف المنتج بنجاح');
} else {
    flash('error', 'حدث خطأ أثناء الحذف');
}

redirect($baseUrl . 'admin/dashboard.php');

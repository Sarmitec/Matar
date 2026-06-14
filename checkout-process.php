<?php
require_once __DIR__ . '/core/init.php';

if (!isLoggedIn()) {
    redirect($baseUrl . 'login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        flash('error', 'خطأ: رمز الأمان غير صحيح');
        redirect($baseUrl . 'checkout.php');
    }

    $shipping_address = trim($_POST['shipping_address']);
    $phone = trim($_POST['phone']);
    $notes = trim($_POST['notes']);

    if (empty($shipping_address) || empty($phone)) {
        flash('error', 'يرجى ملء جميع الحقول المطلوبة');
        redirect($baseUrl . 'checkout.php');
    }

    $cartItems = $cart->getItems();
    if (empty($cartItems)) {
        flash('error', 'سلة المشتريات فارغة');
        redirect($baseUrl . 'products.php');
    }

    $orderModel = new Order();
    $order_id = $orderModel->create($shipping_address, $phone, $notes ?: null, $cartItems);

    if ($order_id) {
        $cart->clear();
        flash('success', 'تم إنشاء الطلب بنجاح! رقم الطلب: ' . 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6)));
        redirect($baseUrl . 'orders.php');
    } else {
        flash('error', 'حدث خطأ أثناء إنشاء الطلب');
        redirect($baseUrl . 'checkout.php');
    }
} else {
    redirect($baseUrl . 'checkout.php');
}

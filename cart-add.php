<?php
require_once __DIR__ . '/core/init.php';

$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($isAjax) {
    header('Content-Type: application/json');
}

if (!isLoggedIn()) {
    if ($isAjax) {
        echo json_encode(['success' => false, 'message' => 'يجب تسجيل الدخول']);
        exit();
    }
    header('Location: ' . ($baseUrl ?? '/') . 'login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['product_id'])) {
    if ($isAjax) {
        echo json_encode(['success' => false, 'message' => 'طلب غير صحيح']);
        exit();
    }
    header('Location: ' . ($baseUrl ?? '/') . 'products.php');
    exit();
}

$product_id = (int)$_POST['product_id'];
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
if ($quantity < 1) $quantity = 1;

$product = $productModel->getById($product_id);
if (!$product) {
    if ($isAjax) {
        echo json_encode(['success' => false, 'message' => 'المنتج غير موجود']);
    } else {
        $_SESSION['cart_error'] = 'المنتج غير موجود';
        header('Location: ' . ($baseUrl ?? '/') . 'products.php');
    }
    exit();
}

if ($product['stock'] <= 0) {
    if ($isAjax) {
        echo json_encode(['success' => false, 'message' => 'المنتج نفذ من المخزون']);
    } else {
        $_SESSION['cart_error'] = 'المنتج نفذ من المخزون';
        header('Location: ' . ($baseUrl ?? '/') . 'products.php');
    }
    exit();
}

$cart = new Cart();
$result = $cart->add($product_id, $quantity);

if ($result) {
    if ($isAjax) {
        echo json_encode([
            'success' => true,
            'message' => 'تمت الإضافة للسلة بنجاح',
            'cartCount' => $cart->getCount()
        ]);
    } else {
        header('Location: ' . ($baseUrl ?? '/') . 'cart.php');
    }
} else {
    if ($isAjax) {
        echo json_encode(['success' => false, 'message' => 'حدث خطأ']);
    } else {
        $_SESSION['cart_error'] = 'حدث خطأ أثناء الإضافة';
        header('Location: ' . ($baseUrl ?? '/') . 'products.php');
    }
}

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('APP_ROOT', __DIR__);

$baseUrl = '/Matar/';

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once APP_ROOT . '/classes/Database.php';
require_once APP_ROOT . '/classes/User.php';
require_once APP_ROOT . '/classes/Product.php';
require_once APP_ROOT . '/classes/Category.php';
require_once APP_ROOT . '/classes/Cart.php';
require_once APP_ROOT . '/classes/Order.php';
require_once APP_ROOT . '/classes/Inventory.php';

$db = Database::getInstance();
$userModel = new User();
$productModel = new Product();
$categoryModel = new Category();
$cart = new Cart();
$cartCount = $cart->getCount();
$categories = $categoryModel->getAll();

function csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

function redirect($url) {
    header("Location: {$url}");
    exit();
}

function flash($key, $message = null) {
    if ($message === null) {
        $value = $_SESSION[$key] ?? null;
        unset($_SESSION[$key]);
        return $value;
    }
    $_SESSION[$key] = $message;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function currentUser() {
    if (isLoggedIn()) {
        $userModel = new User();
        return $userModel->getById($_SESSION['user_id']);
    }
    return null;
}

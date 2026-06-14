<?php
require_once __DIR__ . '/core/init.php';

if (!isLoggedIn()) {
    redirect($baseUrl . 'login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $cart = new Cart();
    $cart->update($product_id, $quantity);
}

redirect($baseUrl . 'cart.php');

<?php
require_once __DIR__ . '/core/init.php';

if (!isLoggedIn()) {
    redirect($baseUrl . 'login.php');
}

if (isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    $cart = new Cart();
    $cart->remove($product_id);
}

redirect($baseUrl . 'cart.php');

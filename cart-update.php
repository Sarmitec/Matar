<?php
require_once __DIR__ . '/core/init.php';

if (!isLoggedIn()) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        echo json_encode(['success' => false, 'message' => 'غير مصرح']);
        exit;
    }
    redirect($baseUrl . 'login.php');
}

$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $cart = new Cart();

    if ($quantity <= 0) {
        $cart->remove($product_id);
        if ($isAjax) {
            $cartTotal = $cart->getTotal();
            $cartItems = $cart->getItems();
            echo json_encode([
                'success' => true,
                'removed' => true,
                'cartTotal' => $cartTotal,
                'cartItemsCount' => count($cartItems),
                'empty' => empty($cartItems)
            ]);
            exit;
        }
    } else {
        $cart->update($product_id, $quantity);
        if ($isAjax) {
            $cartTotal = $cart->getTotal();
            $cartItems = $cart->getItems();
            $updatedItem = null;
            foreach ($cartItems as $item) {
                if ($item['product_id'] == $product_id) {
                    $updatedItem = $item;
                    break;
                }
            }
            echo json_encode([
                'success' => true,
                'removed' => false,
                'subtotal' => $updatedItem ? $updatedItem['subtotal'] : 0,
                'cartTotal' => $cartTotal,
                'cartItemsCount' => count($cartItems),
                'currentQty' => $quantity
            ]);
            exit;
        }
    }
}

if ($isAjax) {
    echo json_encode(['success' => false]);
    exit;
}

redirect($baseUrl . 'cart.php');

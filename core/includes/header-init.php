<?php
require_once __DIR__ . '/../init.php';
$currentUser = currentUser();
$cartCount = $cart->getCount();
$categories = $categoryModel->getAll();

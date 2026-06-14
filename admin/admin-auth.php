<?php
require_once __DIR__ . '/../core/init.php';

if (!isLoggedIn() || !$userModel->isAdmin()) {
    redirect($baseUrl . 'login.php');
}

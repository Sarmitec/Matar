<?php require_once __DIR__ . '/header-init.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'مكتبة مطر'; ?></title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/responsive.css?v=<?php echo time(); ?>">
    <?php if (isset($extraStyles)) echo $extraStyles; ?>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="container header-container">
            <a href="<?php echo $baseUrl; ?>home.php" class="logo">
                <span class="logo-icon"><i class="fas fa-book-open"></i></span>
                <span class="logo-text">مكتبة <strong>مطر</strong></span>
            </a>

            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="القائمة">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="main-nav" id="mainNav">
                <a href="<?php echo $baseUrl; ?>home.php" class="nav-link active">الرئيسية</a>
                <a href="<?php echo $baseUrl; ?>products.php" class="nav-link">المنتجات</a>
                <a href="<?php echo $baseUrl; ?>cart.php" class="nav-link cart-link">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count" id="cartCount"><?php echo $cartCount; ?></span>
                </a>
            </nav>

            <div class="header-actions">
                <?php if ($currentUser): ?>
                    <div class="user-menu">
                        <button class="user-menu-btn">
                            <i class="fas fa-user-circle"></i>
                            <span class="user-name"><?php echo htmlspecialchars($currentUser['store_name'] ?? $currentUser['username']); ?></span>
                        </button>
                        <div class="user-dropdown">
                            <?php if ($currentUser['role'] == 'store'): ?>
                                <a href="<?php echo $baseUrl; ?>orders.php"><i class="fas fa-box"></i> طلباتي</a>
                            <?php endif; ?>
                            <a href="<?php echo $baseUrl; ?>profile.php"><i class="fas fa-cog"></i> الملف الشخصي</a>
                            <a href="<?php echo $baseUrl; ?>logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo $baseUrl; ?>login.php" class="btn btn-outline btn-sm">تسجيل دخول</a>
                    <a href="<?php echo $baseUrl; ?>register.php" class="btn btn-primary btn-sm">أنشئ متجرك</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>
<?php
require_once __DIR__ . '/core/init.php';

$pageTitle = 'الصفحة الرئيسية - مكتبة مطر';
$featured = $productModel->getFeatured(8);
$categoriesData = $categoryModel->getAll();
$currentUser = currentUser();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مكتبة مطر | متجر الكتب</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/responsive.css?v=<?php echo time(); ?>">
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
                <span></span><span></span><span></span>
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

    <!-- Hero -->
    <section class="hero">
        <div class="container hero-content">
            <div class="hero-badge">✨ متجر الكتب الأول لرواد الأعمال الصغار</div>
            <h1>مكتبة <span>مطر</span><br>بوابتك لعالم الكتب</h1>
            <p>متجر إلكتروني متخصص يربط بين المكتبات الصغيرة في سوريا ومكتبة مطر. استمتع بعرض منتجاتنا المميزة واطلبها بسهولة. جودة عالية وأسعار تنافسية.</p>
            <div class="hero-buttons">
                <a href="<?php echo $baseUrl; ?>products.php" class="btn btn-primary btn-cta"><i class="fas fa-shopping-cart"></i> تصفح المنتجات</a>
                <?php if (!$currentUser): ?>
                    <a href="<?php echo $baseUrl; ?>register.php" class="btn btn-outline btn-cta" style="border-color: var(--white); color: var(--white);"><i class="fas fa-store"></i> أنشئ متجرك الآن</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>لماذا مكتبة مطر؟</h2>
                <p>نقدم لك أفضل الخدمات لتجربة تسوق مميزة</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-truck"></i></div>
                    <h3>توصيل سريع</h3>
                    <p>نوفر توصيل سريع لمكتبات مدينة اللاذقية وجميع مدن سوريا</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-tags"></i></div>
                    <h3>أسعار الجملة</h3>
                    <p>أسعار تنافسية خاصة لأصحاب المكتبات والمدارس</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>جودة مضمونة</h3>
                    <p>جميع منتجاتنا أصلية ومضمونة من أفضل دور النشر</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-headset"></i></div>
                    <h3>دعم مستمر</h3>
                    <p>فريق دعم فني متخصص لمساعدتك في أي وقت</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-section">
        <div class="container">
            <div class="section-title">
                <h2>المنتجات المميزة</h2>
                <p>اكتشف أفضل الكتب الأكثر مبيعاً لدينا</p>
            </div>
            <div class="products-table-wrap">
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>المنتج</th>
                            <th>الفئة</th>
                            <th>السعر</th>
                            <th>المخزون</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($featured as $product): ?>
                            <tr data-product-id="<?php echo (int)$product['id']; ?>">
                                <td>
                                    <div class="product-cell-info">
                                        <div class="product-cell-image">
                                            <?php if ($product['image']): ?>
                                                <img src="<?php echo $baseUrl; ?>uploads/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-book book-icon\'></i>';">
                                            <?php else: ?>
                                                <i class="fas fa-book book-icon"></i>
                                            <?php endif; ?>
                                            <?php if ($product['featured']): ?>
                                                <span class="product-badge-table">مميز</span>
                                            <?php endif; ?>
                                        </div>
                                        <span class="product-cell-name"><?php echo htmlspecialchars($product['name']); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($product['category_name']): ?>
                                        <span class="category-badge"><?php echo htmlspecialchars($product['category_name']); ?></span>
                                    <?php else: ?>
                                        <span class="text-light">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="price-value"><?php echo number_format($product['price'], 2); ?></span>
                                    <span class="currency">ل.س جديدة</span>
                                </td>
                                <td>
                                    <?php if ((int)$product['stock'] > 0): ?>
                                        <span class="stock-available"><i class="fas fa-check-circle"></i> متوفر</span>
                                        <span class="stock-count">(<?php echo (int)$product['stock']; ?> نسخة)</span>
                                    <?php else: ?>
                                        <span class="stock-out"><i class="fas fa-times-circle"></i> نفذت الكمية</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ((int)$product['stock'] > 0): ?>
                                        <form action="<?php echo $baseUrl; ?>cart-add.php" method="POST" class="add-to-cart-form add-to-cart-form-table">
                                            <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-primary btn-sm btn-table"><i class="fas fa-cart-plus"></i> أضف للسلة</button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn btn-outline btn-sm btn-table" disabled><i class="fas fa-ban"></i> غير متوفر</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-center mt-30">
                <a href="<?php echo $baseUrl; ?>products.php" class="btn btn-outline" style="padding: 14px 35px; font-size: 1.05rem;"><i class="fas fa-th-large"></i> عرض جميع المنتجات</a>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="container">
            <h2>هل تمتلك مكتبة صغيرة؟</h2>
            <p>انضم إلى عائلة مكتبة مطر واستفد من أسعار الجملة وتوصيل سريع لجميع احتياجاتك</p>
            <a href="<?php echo $baseUrl; ?>register.php" class="btn btn-primary btn-cta"><i class="fas fa-user-plus"></i> سجل كمتجر الآن</a>
        </div>
    </section>

    <?php require_once __DIR__ . '/core/includes/footer.php'; ?>

</body>
</html>

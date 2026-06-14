<?php
require_once __DIR__ . '/core/init.php';

$pageTitle = 'المنتجات - مكتبة مطر';

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_name = '';

if ($search_query !== '') {
    $products = $productModel->search($search_query);
    $total = count($products);
} elseif ($category_id) {
    $cat = $categoryModel->getById($category_id);
    $category_name = $cat ? $cat['name'] : '';
    $products = $productModel->getAll(50, 0, $category_id, false);
    $total = $productModel->count($category_id);
} else {
    $products = $productModel->getAll(50, 0, null, false);
    $total = $productModel->count();
}

$categoriesData = $categoryModel->getAll();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category_name ? $category_name . ' - مكتبة مطر' : 'المنتجات - مكتبة مطر'; ?></title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/responsive.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php require_once __DIR__ . '/core/includes/header.php'; ?>

    <div class="breadcrumb">
        <div class="container">
            <a href="<?php echo $baseUrl; ?>home.php">الرئيسية</a>
            <span>/</span>
            <span class="current"><?php echo $category_name ?: 'جميع المنتجات'; ?></span>
        </div>
    </div>

    <section class="products-section">
        <div class="container">
            <div class="section-title">
                <h2><?php echo $category_name ?: 'جميع المنتجات'; ?></h2>
                <p>عرض <?php echo $total; ?> منتج متاح حالياً</p>
            </div>

            <div class="search-wrapper">
                <form method="GET" action="<?php echo $baseUrl; ?>products.php" class="search-bar" id="searchForm">
                    <input type="hidden" name="category" id="searchCategory" value="<?php echo $category_id ?? ''; ?>">
                    <input type="text" name="search" id="searchInput" placeholder="ابحث عن كتاب..." autocomplete="off" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
                <div class="search-suggestions" id="searchSuggestions"></div>
            </div>

            <div class="category-filter">
                <a href="#" class="category-link <?php echo $category_id === null && !isset($_GET['search']) ? 'active' : ''; ?>" data-category="">الكل</a>
                <?php foreach ($categoriesData as $cat): ?>
                    <a href="#" class="category-link <?php echo ($category_id == $cat['id'] && !isset($_GET['search'])) ? 'active' : ''; ?>" data-category="<?php echo $cat['id']; ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="products-table-wrap" id="productsTableWrap">
                <table class="products-table" id="productsTable">
                    <thead>
                        <tr>
                            <th>المنتج</th>
                            <th>الفئة</th>
                            <th>السعر</th>
                            <th>المخزون</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody id="productsTableBody">
                        <?php foreach ($products as $product): ?>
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
                <div class="table-empty-state" id="tableEmptyState" style="display: none;">
                    <i class="fas fa-search"></i>
                    <h2>لا توجد منتجات</h2>
                    <p>لا توجد منتجات تطابق بحثك. جرب كلمات بحث مختلفة.</p>
                </div>
            </div>

            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <h2>لا توجد منتجات</h2>
                    <p>لا توجد منتجات تطابق بحثك. جرب كلمات بحث مختلفة.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>


</body>
</html>

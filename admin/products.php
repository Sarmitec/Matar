<?php
require_once __DIR__ . '/../core/init.php';
require_once __DIR__ . '/admin-auth.php';

$pageTitle = 'المنتجات - لوحة التحكم';
$productModel = new Product();
$products = $productModel->getAll(200, 0);
$categories = $productModel->getAllCategories();
$currentUser = currentUser();

$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $products = $productModel->search($search);
} elseif ($category_filter) {
    $products = array_filter($products, function($p) use ($category_filter) {
        return (int)$p['category_id'] == $category_filter;
    });
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/responsive.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .page-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .search-bar {
            display: flex;
            max-width: 400px;
            flex: 1;
        }
        .search-bar input {
            flex: 1;
            padding: 10px 16px;
            border: 2px solid var(--border);
            border-left: none;
            border-radius: var(--radius-sm) 0 0 var(--radius-sm);
            font-family: 'Tajawal', sans-serif;
            font-size: 0.95rem;
        }
        .search-bar input:focus {
            outline: none;
            border-color: var(--accent);
        }
        .search-bar button {
            padding: 10px 18px;
            background: var(--accent);
            color: var(--white);
            border: none;
            border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
            cursor: pointer;
        }
        .category-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }
        .category-filter a {
            padding: 6px 16px;
            border-radius: 50px;
            border: 2px solid var(--border);
            font-size: 0.85rem;
            font-weight: 600;
            transition: var(--transition);
            background: var(--white);
        }
        .category-filter a:hover, .category-filter a.active {
            background: var(--accent);
            color: var(--white);
            border-color: var(--accent);
        }
    </style>
</head>
<body>

<header class="admin-header">
    <div class="container">
        <a href="<?php echo $baseUrl; ?>admin/dashboard.php" class="logo">
            <span class="logo-icon"><i class="fas fa-cogs"></i></span>
            <span>لوحة تحكم <strong>مطر</strong></span>
        </a>
        <nav class="admin-nav">
            <a href="<?php echo $baseUrl; ?>admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> الرئيسية</a>
            <a href="<?php echo $baseUrl; ?>admin/products.php" class="active"><i class="fas fa-boxes"></i> المنتجات</a>
            <a href="<?php echo $baseUrl; ?>admin/add-product.php"><i class="fas fa-plus-circle"></i> إضافة منتج</a>
            <a href="<?php echo $baseUrl; ?>admin/orders.php"><i class="fas fa-shopping-cart"></i> الطلبات</a>
            <a href="<?php echo $baseUrl; ?>admin/subscribers.php"><i class="fas fa-users"></i> المشتركين</a>
            <a href="<?php echo $baseUrl; ?>admin/inventory.php"><i class="fas fa-warehouse"></i> المخزون</a>
            <a href="<?php echo $baseUrl; ?>home.php" target="_blank"><i class="fas fa-store"></i> المتجر</a>
            <a href="<?php echo $baseUrl; ?>logout.php" style="background: rgba(231,76,60,0.2);"><i class="fas fa-sign-out-alt"></i> خروج</a>
        </nav>
    </div>
</header>

<main>
<div class="container admin-content">

    <div class="page-header" style="margin-bottom: 30px;">
        <h1>📦 إدارة المنتجات</h1>
        <p>إضافة، تعديل، وحذف المنتجات</p>
    </div>

    <div class="page-actions">
        <a href="<?php echo $baseUrl; ?>admin/add-product.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> إضافة منتج جديد
        </a>
        <form method="GET" action="" class="search-bar">
            <input type="text" name="search" placeholder="ابحث عن منتج..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="category-filter">
        <a href="<?php echo $baseUrl; ?>admin/products.php" class="<?php echo $category_filter === null && $search === '' ? 'active' : ''; ?>">الكل</a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?php echo $baseUrl; ?>admin/products.php?category=<?php echo $cat['id']; ?>"
               class="<?php echo ($category_filter == $cat['id'] && $search === '') ? 'active' : ''; ?>">
               <?php echo htmlspecialchars($cat['name']); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>المنتج</th>
                    <th>التصنيف</th>
                    <th>السعر</th>
                    <th>المخزون</th>
                    <th>الحالة</th>
                    <th>مميز</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <?php if ($product['image']): ?>
                                    <img src="<?php echo $baseUrl; ?>uploads/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                         style="width: 45px; height: 45px; border-radius: 6px; object-fit: cover;"
                                         onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect fill=%22%23eee%22 width=%22100%22 height=%22100%22/><text x=%2250%22 y=%2255%22 text-anchor=%22middle%22 font-size=%2230%22>📚</text></svg>'">
                                <?php else: ?>
                                    <div style="width: 45px; height: 45px; border-radius: 6px; background: var(--bg); display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">📚</div>
                                <?php endif; ?>
                                <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($product['category_name'] ?? 'بدون تصنيف'); ?></td>
                        <td><strong><?php echo number_format($product['price'], 2); ?> ل.س جديدة</strong></td>
                        <td>
                            <?php if ((int)$product['stock'] > 0): ?>
                                <span class="badge badge-success"><?php echo (int)$product['stock']; ?> نسخة</span>
                            <?php else: ?>
                                <span class="badge badge-danger">نفذ</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ((int)$product['active']): ?>
                                <span class="badge badge-success">نشط</span>
                            <?php else: ?>
                                <span class="badge badge-warning">مخفي</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ((int)$product['featured']): ?>
                                <span class="badge badge-info">مميز</span>
                            <?php else: ?>
                                <span class="badge badge-warning">عادي</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="<?php echo $baseUrl; ?>admin/edit-product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline btn-sm">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                                <a href="<?php echo $baseUrl; ?>admin/delete-product.php?id=<?php echo $product['id']; ?>" 
                                   class="btn btn-outline btn-sm" 
                                   style="border-color: #e74c3c; color: #e74c3c;"
                                   onclick="return confirm('حذف هذا المنتج نهائياً؟')">
                                    <i class="fas fa-trash"></i> حذف
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-light);">
                            <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                            لا توجد منتجات تطابق بحثك
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</main>

<script src="<?php echo $baseUrl; ?>assets/js/main.js"></script>
</body>
</html>

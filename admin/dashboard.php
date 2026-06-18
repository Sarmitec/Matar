<?php
require_once __DIR__ . '/../core/init.php';
require_once __DIR__ . '/admin-auth.php';

if (!isLoggedIn() || !$userModel->isAdmin()) {
    redirect($baseUrl . 'login.php');
}

$pageTitle = 'لوحة التحكم - مكتبة مطر';
$productModel = new Product();
$products = $productModel->getAll(100, 0);
$totalProducts = $productModel->count();
$categories = $productModel->getAllCategories();
$currentUser = currentUser();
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
        .admin-header {
            background: var(--primary);
            color: var(--white);
            padding: 15px 0;
            box-shadow: var(--shadow-lg);
        }
        .admin-header .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }
        .admin-header .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--white);
        }
        .admin-header .logo-icon {
            font-size: 1.8rem;
            color: var(--gold);
        }
        .admin-nav {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .admin-nav a {
            padding: 8px 18px;
            border-radius: var(--radius-sm);
            color: var(--white);
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition);
            background: rgba(255,255,255,0.1);
        }
        .admin-nav a:hover, .admin-nav a.active {
            background: var(--accent);
            color: var(--white);
        }
        .admin-content {
            padding: 30px 0;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(230, 126, 34, 0.1);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        .stat-info h3 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 5px;
        }
        .stat-info p {
            color: var(--text-light);
            font-size: 0.9rem;
        }
        .admin-table-wrap {
            overflow-x: auto;
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }
        .admin-table th {
            background: var(--primary);
            color: var(--white);
            padding: 14px 18px;
            text-align: right;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .admin-table td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        .admin-table tr:last-child td {
            border-bottom: none;
        }
        .badge {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
        }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-danger { background: #f8d7da; color: #721c24; }
        .badge-info { background: #d1ecf1; color: #0c5460; }
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.8rem;
            border-radius: var(--radius-sm);
        }
        .btn-group {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        @media (max-width: 768px) {
            .admin-header .container {
                flex-direction: column;
                align-items: flex-start;
            }
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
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
            <a href="<?php echo $baseUrl; ?>admin/dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> الرئيسية</a>
            <a href="<?php echo $baseUrl; ?>admin/products.php"><i class="fas fa-boxes"></i> المنتجات</a>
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
        <h1>📊 لوحة التحكم</h1>
        <p>مرحباً، <?php echo htmlspecialchars($currentUser['store_name'] ?? $currentUser['username']); ?></p>
    </div>

    <?php if ($message = flash('success')): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($message = flash('error')): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-boxes"></i></div>
            <div class="stat-info">
                <h3><?php echo $totalProducts; ?></h3>
                <p>إجمالي المنتجات</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(39,174,96,0.1); color: #27ae60;"><i class="fas fa-book"></i></div>
            <div class="stat-info">
                <h3><?php echo count($categories); ?></h3>
                <p>التصنيفات</p>
            </div>
        </div>
    </div>

    <div class="section-title" style="text-align: right; margin-bottom: 25px;">
        <h2>📦 آخر المنتجات المضافة</h2>
        <p>عرض جميع المنتجات في المتجر</p>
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
                            <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                            لا توجد منتجات بعد. <a href="<?php echo $baseUrl; ?>admin/add-product.php" style="color: var(--accent); font-weight: 600;">أضف منتجك الأول</a>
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

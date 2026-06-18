<?php
require_once __DIR__ . '/../core/init.php';
require_once __DIR__ . '/admin-auth.php';

$inventory = new Inventory();
$currentUser = currentUser();

$summary = $inventory->getInventorySummary();
$products = $productModel->getAll(500, 0);

$filter = $_GET['filter'] ?? 'all';
$search = trim($_GET['search'] ?? '');

$outOfStock = $inventory->getOutOfStockProducts(20);
$lowStock = $inventory->getLowStockProducts(10, 20);
$recentMovements = $inventory->getRecentMovements(15);
$topRestock = $inventory->getTopRestockProducts(10);

$filtered = [];

if ($search !== '') {
    $filtered = array_filter($products, function($p) use ($search) {
        return stripos($p['name'], $search) !== false || stripos($p['category_name'] ?? '', $search) !== false;
    });
    $displayProducts = array_values($filtered);
} else {
    $displayProducts = $products;
    if ($filter === 'out_of_stock') {
        $displayProducts = $outOfStock;
    } elseif ($filter === 'low_stock') {
        $displayProducts = $lowStock;
    } elseif ($filter === 'healthy') {
        $displayProducts = array_filter($products, fn($p) => $p['stock'] > $p['min_stock_threshold']);
        $displayProducts = array_values($displayProducts);
    }
}

$totalValue = (float)($summary['total_value'] ?? 0);

$pages = [
    'all' => count($products),
    'out_of_stock' => count($outOfStock),
    'low_stock' => count($lowStock),
    'healthy' => count(array_filter($products, fn($p) => $p['stock'] > $p['min_stock_threshold'])),
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المخزون - لوحة التحكم</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/responsive.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .inv-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 28px; }
        .inv-card {
            background: var(--white); border-radius: var(--radius); padding: 22px;
            box-shadow: var(--shadow); border: 1px solid var(--border);
            display: flex; align-items: center; gap: 18px;
            transition: var(--transition);
        }
        .inv-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
        .inv-icon {
            width: 54px; height: 54px; border-radius: var(--radius);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; flex-shrink: 0;
        }
        .inv-icon-total { background: rgba(230,126,34,0.1); color: var(--accent); }
        .inv-icon-out { background: #fdecea; color: #c0392b; }
        .inv-icon-low { background: #fff3cd; color: #856404; }
        .inv-icon-healthy { background: #d4edda; color: #155724; }
        .inv-icon-value { background: #eaf1ff; color: #2980b9; }
        .inv-value { font-size: 1.7rem; font-weight: 800; color: var(--primary); margin-bottom: 4px; }
        .inv-label { font-size: 0.85rem; color: var(--text-light); }

        .filter-tabs { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px; align-items: center; }
        .filter-tab {
            padding: 8px 18px; border-radius: 50px; border: 2px solid var(--border);
            font-size: 0.9rem; font-weight: 600; transition: var(--transition);
            text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
            background: var(--white);
        }
        .filter-tab:hover { border-color: var(--accent); color: var(--accent); }
        .filter-tab.active { background: var(--accent); color: var(--white); border-color: var(--accent); }
        .badge-sub { font-size: 0.7rem; background: rgba(0,0,0,0.15); color: inherit; padding: 2px 8px; border-radius: 50px; font-weight: 700; }
        .filter-tab.active .badge-sub { background: rgba(255,255,255,0.3); }

        .alert-box { border-radius: var(--radius); padding: 18px 22px; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 15px; }
        .alert-danger { background: #fdecea; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .alert-box i { font-size: 1.3rem; margin-top: 2px; }

        .mov-item { display: flex; align-items: center; gap: 15px; padding: 14px 18px; border-bottom: 1px solid var(--border);}
        .mov-item:hover { background: var(--bg); }
        .mov-item:last-child { border-bottom: none; }
        .mov-icon { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.95rem; flex-shrink: 0; }
        .mov-in { background: #d4edda; color: #155724; }
        .mov-out { background: #fdecea; color: #721c24; }
        .mov-adjust { background: #fff3cd; color: #856404; }
        .mov-qty { font-weight: 800; font-size: 1rem; }
        .mov-qty.positive { color: #27ae60; }
        .mov-qty.negative { color: #e74c3c; }

        .action-btn {
            padding: 6px 14px; border-radius: var(--radius-sm); font-size: 0.8rem; font-weight: 600;
            border: 2px solid var(--border); background: var(--white); cursor: pointer;
            transition: var(--transition); display: inline-flex; align-items: center; gap: 6px;
        }
        .action-btn:hover { border-color: var(--accent); color: var(--accent); }
        .action-btn.primary { background: var(--accent); color: var(--white); border-color: var(--accent); }
        .action-btn.primary:hover { opacity: 0.9; }

        .restock-badge {
            display: inline-flex; align-items: center; gap: 4px; background: #fff3cd;
            color: #856404; font-size: 0.75rem; padding: 3px 10px; border-radius: 50px;
            font-weight: 700; animation: pulse 2s infinite;
        }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.7; } }

        .cell-icon { cursor: pointer; transition: var(--transition); padding: 3px 6px; border-radius: var(--radius-sm); }
        .cell-icon:hover { background: rgba(0,0,0,0.05); transform: scale(1.2); }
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
            <a href="<?php echo $baseUrl; ?>admin/products.php"><i class="fas fa-boxes"></i> المنتجات</a>
            <a href="<?php echo $baseUrl; ?>admin/add-product.php"><i class="fas fa-plus-circle"></i> إضافة منتج</a>
            <a href="<?php echo $baseUrl; ?>admin/orders.php"><i class="fas fa-shopping-cart"></i> الطلبات</a>
            <a href="<?php echo $baseUrl; ?>admin/subscribers.php"><i class="fas fa-users"></i> المشتركين</a>
            <a href="<?php echo $baseUrl; ?>admin/inventory.php" class="active"><i class="fas fa-warehouse"></i> المخزون</a>
            <a href="<?php echo $baseUrl; ?>home.php" target="_blank"><i class="fas fa-store"></i> المتجر</a>
            <a href="<?php echo $baseUrl; ?>logout.php" style="background: rgba(231,76,60,0.2);"><i class="fas fa-sign-out-alt"></i> خروج</a>
        </nav>
    </div>
</header>

<main>
<div class="container admin-content">

    <div class="page-header" style="margin-bottom: 30px;">
        <h1>🏭 إدارة المخزون</h1>
        <p>مراقبة وإدارة مخزون المنتجات وتتبع جميع الحركات</p>
    </div>

    <?php if ($message = flash('success')): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($message = flash('error')): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if ((int)$summary['out_of_stock'] > 0): ?>
    <div class="alert-box alert-danger">
        <i class="fas fa-exclamation-triangle"></i>
        <div><strong>تنبيه!</strong> يوجد <strong><?php echo (int)$summary['out_of_stock']; ?></strong> منتج نفذت كمية مخزونه تماماً. يرجى إعادة التموين فوراً.</div>
        <a href="?filter=out_of_stock<?php echo $search ? '&search='.urlencode($search) : ''; ?>" 
           class="btn btn-primary btn-sm" style="margin-right: auto; white-space: nowrap;">عرض المنتجات</a>
    </div>
    <?php endif; ?>

    <?php if ((int)$summary['low_stock'] > 0): ?>
    <div class="alert-box alert-warning">
        <i class="fas fa-bell"></i>
        <div><strong>تنبيه!</strong> يوجد <strong><?php echo (int)$summary['low_stock']; ?></strong> منتج مخزونه منخفض. يُنصح بزيادة المخزون قريباً.</div>
        <a href="?filter=low_stock<?php echo $search ? '&search='.urlencode($search) : ''; ?>" 
           class="btn btn-outline btn-sm" style="margin-right: auto; white-space: nowrap;">عرض المنتجات</a>
    </div>
    <?php endif; ?>

    <div class="inv-grid">
        <div class="inv-card">
            <div class="inv-icon inv-icon-total"><i class="fas fa-boxes"></i></div>
            <div>
                <div class="inv-value"><?php echo (int)$summary['total_products']; ?></div>
                <div class="inv-label">إجمالي المنتجات</div>
            </div>
        </div>
        <div class="inv-card">
            <div class="inv-icon inv-icon-out"><i class="fas fa-times-circle"></i></div>
            <div>
                <div class="inv-value"><?php echo (int)$summary['out_of_stock']; ?></div>
                <div class="inv-label">نفذ المخزون</div>
            </div>
        </div>
        <div class="inv-card">
            <div class="inv-icon inv-icon-low"><i class="fas fa-exclamation-triangle"></i></div>
            <div>
                <div class="inv-value"><?php echo (int)$summary['low_stock']; ?></div>
                <div class="inv-label">مخزون منخفض</div>
            </div>
        </div>
        <div class="inv-card">
            <div class="inv-icon inv-icon-healthy"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="inv-value"><?php echo (int)$summary['healthy']; ?></div>
                <div class="inv-label">مخزون صحي</div>
            </div>
        </div>
        <div class="inv-card">
            <div class="inv-icon inv-icon-value"><i class="fas fa-coins"></i></div>
            <div>
                <div class="inv-value"><?php echo number_format($totalValue / 1000000, 1); ?>M</div>
                <div class="inv-label">القيمة الإجمالية (ل.س)</div>
            </div>
        </div>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
        <div>
            <h2>📋 جدول المخزون</h2>
            <p style="color: var(--text-light); margin-top: 5px; font-size: 0.9rem;">عرض مستوى المخزون لجميع المنتجات</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <form method="GET" action="" style="display: flex; gap: 8px; flex-wrap: wrap;">
                <input type="text" name="search" placeholder="بحث عن منتج..." value="<?php echo htmlspecialchars($search); ?>" 
                       style="padding: 10px 16px; border: 2px solid var(--border); border-radius: var(--radius-sm); font-family: 'Tajawal'; font-size: 0.9rem; min-width: 200px;">
                <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                <?php if ($search !== ''): ?>
                    <a href="?filter=<?php echo htmlspecialchars($filter); ?>" class="btn btn-outline"><i class="fas fa-times"></i></a>
                <?php endif; ?>
            </form>
            <a href="<?php echo $baseUrl; ?>admin/add-product.php" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة منتج</a>
        </div>
    </div>

    <div class="filter-tabs">
        <a href="?filter=all<?php echo $search ? '&search='.urlencode($search) : ''; ?>" 
           class="filter-tab <?php echo $filter==='all'?'active':''; ?>">
            <i class="fas fa-layer-group"></i> الكل <span class="badge-sub"><?php echo $pages['all']; ?></span>
        </a>
        <a href="?filter=out_of_stock<?php echo $search ? '&search='.urlencode($search) : ''; ?>" 
           class="filter-tab <?php echo $filter==='out_of_stock'?'active':''; ?>"<?php echo $filter==='out_of_stock'?' style="background:#c0392b;border-color:#c0392b;"':''; ?>>
            <i class="fas fa-times-circle"></i> نفذ المخزون <span class="badge-sub"><?php echo $pages['out_of_stock']; ?></span>
        </a>
        <a href="?filter=low_stock<?php echo $search ? '&search='.urlencode($search) : ''; ?>" 
           class="filter-tab <?php echo $filter==='low_stock'?'active':''; ?>"<?php echo $filter==='low_stock'?' style="background:#f39c12;border-color:#f39c12;"':''; ?>>
            <i class="fas fa-exclamation-triangle"></i> مخزون منخفض <span class="badge-sub"><?php echo $pages['low_stock']; ?></span>
        </a>
        <a href="?filter=healthy<?php echo $search ? '&search='.urlencode($search) : ''; ?>" 
           class="filter-tab <?php echo $filter==='healthy'?'active':''; ?>"<?php echo $filter==='healthy'?' style="background:#27ae60;border-color:#27ae60;"':''; ?>>
            <i class="fas fa-check-circle"></i> مخزون صحي <span class="badge-sub"><?php echo $pages['healthy']; ?></span>
        </a>
    </div>

    <div class="admin-table-wrap" style="margin-bottom: 40px;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>المنتج</th>
                    <th>التصنيف</th>
                    <th>المخزون</th>
                    <th>الحد الأدنى</th>
                    <th>الحالة</th>
                    <th>القيمة</th>
                    <th>آخر إعادة تموين</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($displayProducts as $product):
                    $remaining = ($product['stock'] / max(1, $product['min_stock_threshold'])) * 100;
                    $status_class = 'badge-danger'; $status_text = 'نفذ'; $bar_color = '#e74c3c';
                    if ($product['stock'] > 0) {
                        if ($product['stock'] <= $product['min_stock_threshold']) {
                            $status_class = 'badge-warning'; $status_text = 'منخفض'; $bar_color = '#f39c12';
                        } else {
                            $status_class = 'badge-success'; $status_text = 'صحي'; $bar_color = '#27ae60';
                        }
                    }
                    $needsRestock = $product['stock'] <= $product['min_stock_threshold'];
                    $pValue = $product['stock'] * $product['price'];
                    $lastR = !empty($product['last_restock_date']) ? date('Y-m-d', strtotime($product['last_restock_date'])) : '—';
                ?>
                <tr>
                    <td><?php echo $product['id']; ?></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <?php if ($product['image']): ?>
                                <img src="<?php echo $baseUrl; ?>uploads/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                     style="width:42px;height:42px;border-radius:6px;object-fit:cover;"
                                     onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><rect fill=%22%23eee%22 width=%22100%22 height=%22100%22/><text x=%2250%22 y=%2255%22 text-anchor=%22middle%22 font-size=%2230%22>📚</text></svg>'">
                            <?php else: ?>
                                <div style="width:42px;height:42px;border-radius:6px;background:var(--bg);display:flex;align-items:center;justify-content:center;font-size:1.2rem;">📚</div>
                            <?php endif; ?>
                            <div>
                                <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                <div style="font-size:0.78rem;color:var(--text-light);"><?php echo number_format($product['price'],2); ?> ل.س</div>
                            </div>
                            <?php if ($needsRestock): ?>
                                <span class="restock-badge"><i class="fas fa-sync-alt"></i> يحتاج تموين</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($product['category_name'] ?? 'بدون تصنيف'); ?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;min-width:150px;">
                            <div style="flex:1;background:#e9ecef;border-radius:8px;height:8px;overflow:hidden;">
                                <div style="height:100%;background:<?php echo $bar_color; ?>;width:<?php echo min(100,$remaining); ?>%;border-radius:8px;transition:width 0.5s;"></div>
                            </div>
                            <strong style="font-size:1rem;min-width:40px;text-align:center;"><?php echo (int)$product['stock']; ?></strong>
                        </div>
                    </td>
                    <td><span style="font-weight:600;"><?php echo (int)$product['min_stock_threshold']; ?></span></td>
                    <td><span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                    <td><strong><?php echo number_format($pValue,2); ?> ل.س</strong></td>
                    <td><?php echo $lastR; ?></td>
                    <td>
                        <div class="btn-group">
                            <span onclick="openRestockModal(<?php echo $product['id']; ?>,'<?php echo htmlspecialchars($product['name']); ?>',<?php echo (int)$product['stock']; ?>)" 
                                  class="cell-icon" title="زيادة مخزون"><i class="fas fa-plus-circle" style="color:#27ae60;font-size:1.1rem;"></i></span>
                            <span onclick="openRestockModal(<?php echo $product['id']; ?>,'<?php echo htmlspecialchars($product['name']); ?>',<?php echo (int)$product['stock']; ?>,'withdraw','سحب من المخزون','➖','سحب','btn-outline')" 
                                  class="cell-icon" title="سحب"><i class="fas fa-minus-circle" style="color:#e74c3c;font-size:1.1rem;"></i></span>
                            <span onclick="openRestockModal(<?php echo $product['id']; ?>,'<?php echo htmlspecialchars($product['name']); ?>',<?php echo (int)$product['stock']; ?>,'adjust','تعديل المخزون','🔄','تعديل','btn-outline')" 
                                  class="cell-icon" title="تعديل يدوي"><i class="fas fa-sliders-h" style="color:#2980b9;font-size:1.1rem;"></i></span>
                            <a href="<?php echo $baseUrl; ?>admin/edit-product.php?id=<?php echo $product['id']; ?>" class="cell-icon" title="تعديل المنتج"><i class="fas fa-cog" style="font-size:1.1rem;"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($displayProducts)): ?>
                <tr>
                    <td colspan="9" style="text-align:center;padding:50px;color:var(--text-light);">
                        <i class="fas fa-check-double" style="font-size:3rem;margin-bottom:15px;display:block;"></i>
                        <?php if ($filter==='healthy'): ?>ممتاز! جميع المنتجات لديها مخزون صحي.<?php elseif ($filter==='out_of_stock'): ?>رائع! لا توجد منتجات نفذ مخزونها.<?php else: ?>لا توجد منتجات تطابق البحث.<?php endif; ?>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($recentMovements)): ?>
    <div style="text-align:right;margin-bottom:20px;">
        <h2>📜 آخر حركات المخزون</h2>
        <p style="color:var(--text-light);margin-top:5px;font-size:0.9rem;">آخر 15 عملية تعديل على المخزون</p>
    </div>
    <div class="admin-table-wrap" style="margin-bottom: 40px;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>المنتج</th>
                    <th>نوع العملية</th>
                    <th>الكمية</th>
                    <th>قبل</th>
                    <th>بعد</th>
                    <th>ملاحظات</th>
                    <th>تم بواسطة</th>
                    <th>التاريخ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentMovements as $idx => $mov):
                    $icons = ['sale'=>'fa-shopping-cart','return'=>'fa-undo','restock'=>'fa-truck-loading','withdrawal'=>'fa-arrow-down','adjustment'=>'fa-sliders-h','waste'=>'fa-trash-alt'];
                    $labels = ['sale'=>'بيع','return'=>'مرتجع','restock'=>'إضافة مخزون','withdrawal'=>'سحب','adjustment'=>'تعديل يدوي','waste'=>'تالف'];
                    $icon = $icons[$mov['type']] ?? 'fas fa-circle';
                    $label = $labels[$mov['type']] ?? $mov['type'];
                    $tc = in_array($mov['type'],['sale','withdrawal','waste']) ? 'mov-out' : 'mov-in';
                    $qc = $mov['quantity'] > 0 ? 'positive' : 'negative';
                    $qs = $mov['quantity'] > 0 ? '+' : '';
                ?>
                <tr<?php echo $idx%2?' style="background:var(--bg);"':''; ?>>
                    <td><?php echo (int)$mov['id']; ?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <?php if (!empty($mov['product_image'])): ?>
                                <img src="<?php echo $baseUrl; ?>uploads/products/<?php echo htmlspecialchars($mov['product_image']); ?>" 
                                     style="width:30px;height:30px;border-radius:4px;object-fit:cover;" onerror="this.style.display='none'">
                            <?php endif; ?>
                            <strong><?php echo htmlspecialchars($mov['product_name'] ?? 'منتج محذوف'); ?></strong>
                        </div>
                    </td>
                    <td>
                        <span class="mov-icon <?php echo $tc; ?>" style="display:inline-flex;padding:4px 10px;border-radius:50px;font-size:0.8rem;width:auto;height:auto;">
                            <i class="fas <?php echo $icon; ?>"></i>
                        </span>
                        <?php echo $label; ?>
                    </td>
                    <td><span class="mov-qty <?php echo $qc; ?>"><?php echo $qs.(int)$mov['quantity']; ?></span></td>
                    <td><?php echo (int)$mov['stock_before']; ?></td>
                    <td><strong><?php echo (int)$mov['stock_after']; ?></strong></td>
                    <td style="font-size:0.85rem;max-width:180px;"><?php echo htmlspecialchars($mov['notes'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($mov['operator'] ?? 'النظام'); ?></td>
                    <td style="font-size:0.85rem;"><?php echo date('Y-m-d H:i',strtotime($mov['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <?php if (!empty($topRestock)): ?>
    <div style="text-align:right;margin-bottom:20px;">
        <h2>🚨 الأكثر حاجة لإعادة التموين</h2>
        <p style="color:var(--text-light);margin-top:5px;font-size:0.9rem;">المنتجات مرتبة حسب الأقل مخزوناً</p>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>المنتج</th>
                    <th>التصنيف</th>
                    <th>المخزون الحالي</th>
                    <th>الحد الأدنى</th>
                    <th>نسبة التموين</th>
                    <th>إجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($topRestock as $product):
                    $needed = max(0, $product['min_stock_threshold'] - $product['stock']);
                    $ratio = $product['stock'] / $product['min_stock_threshold'];
                    $urgent = $product['stock'] == 0;
                ?>
                <tr<?php echo $urgent ? ' style="background:#fff5f5;"':''; ?>>
                    <td><?php echo $product['id']; ?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <?php if (!empty($product['image'])): ?>
                                <img src="<?php echo $baseUrl; ?>uploads/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                     style="width:35px;height:35px;border-radius:5px;object-fit:cover;" onerror="this.style.display='none'">
                            <?php endif; ?>
                            <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($product['category_name'] ?? '-'); ?></td>
                    <td><strong style="font-size:1.1rem;color:<?php echo $urgent?'#e74c3c':'#f39c12'; ?>;"><?php echo (int)$product['stock']; ?></strong></td>
                    <td><?php echo (int)$product['min_stock_threshold']; ?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;min-width:120px;">
                            <div style="flex:1;background:#e9ecef;border-radius:6px;height:6px;">
                                <div style="height:100%;background:<?php echo $urgent?'#e74c3c':'#f39c12'; ?>;width:<?php echo min(100, $ratio * 100); ?>%;border-radius:6px;"></div>
                            </div>
                            <span style="font-size:0.8rem;font-weight:600;"><?php echo round($ratio*100); ?>%</span>
                        </div>
                    </td>
                    <td>
                        <span onclick="openRestockModal(<?php echo $product['id']; ?>,'<?php echo htmlspecialchars($product['name']); ?>',<?php echo (int)$product['stock']; ?>)" 
                              class="cell-icon" title="زيادة مخزون">
                            <i class="fas fa-plus-circle" style="color:#27ae60;font-size:1.3rem;"></i>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

</div>
</main>

<?php require_once __DIR__ . '/includes/modal.php'; ?>

<?php if (!empty($topRestock) || !empty($displayProducts)): ?>
<script>
function openRestockModal(productId, productName, currentStock, action, title, emoji, btnText, btnClass) {
    action = action || 'restock';
    title = title || 'إضافة مخزون';
    emoji = emoji || '📦';
    btnText = btnText || 'إضافة للمخزون';
    btnClass = btnClass || 'btn-primary';

    document.getElementById('modalProductName').textContent = productName;
    document.getElementById('modalProductStock').innerHTML = 'المخزون الحالي: <strong>' + currentStock + '</strong>';
    document.getElementById('modalProductId').value = productId;
    document.getElementById('modalAction').value = action;
    document.getElementById('modalTitle').innerHTML = title;
    document.getElementById('modalEmoji').textContent = emoji;

    const qtyInput = document.getElementById('modalQuantity');
    const qtyLabel = document.getElementById('modalQtyLabel');
    const submitBtn = document.getElementById('modalSubmitBtn');

    submitBtn.textContent = btnText;
    submitBtn.className = 'btn ' + btnClass;

    if (action === 'restock') {
        qtyLabel.textContent = 'الكمية المضافة';
        qtyInput.setAttribute('min', '1');
        qtyInput.removeAttribute('max');
        qtyInput.value = '';
        qtyInput.required = true;
        const t = thresholdMatch[productId] || 10;
        document.getElementById('suggestedQty').textContent = Math.max(t, Math.ceil(t * 1.5));
    } else if (action === 'withdraw') {
        qtyLabel.textContent = 'الكمية المسحوبة';
        qtyInput.setAttribute('min', '1');
        qtyInput.setAttribute('max', currentStock);
        qtyInput.value = '';
        qtyInput.required = true;
    } else if (action === 'waste') {
        qtyLabel.textContent = 'الكمية المسجلة كتالف';
        qtyInput.setAttribute('min', '1');
        qtyInput.setAttribute('max', currentStock);
        qtyInput.value = '';
        qtyInput.required = true;
    } else if (action === 'adjust') {
        qtyLabel.textContent = 'التعديل (مثال: +5 أو -3)';
        qtyInput.removeAttribute('min');
        qtyInput.removeAttribute('max');
        qtyInput.value = '';
        qtyInput.required = false;
    }

    document.getElementById('modalOverlay').style.display = 'flex';
    setTimeout(() => qtyInput.focus(), 100);
}

function closeModal() {
    document.getElementById('modalOverlay').style.display = 'none';
}

document.getElementById('modalOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

document.getElementById('modalSubmitBtn').addEventListener('click', function(e) {
    e.preventDefault();
    const fd = new FormData(document.getElementById('actionForm'));
    fetch('<?php echo $baseUrl; ?>admin/inventory-actions.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
        if (d.success) window.location.reload();
        else alert(d.message || 'حدث خطأ');
    })
    .catch(() => alert('حدث خطأ في الاتصال'));
});

document.addEventListener('keydown', e => { if (e.key==='Escape') closeModal(); });
</script>
<?php endif; ?>

<script src="<?php echo $baseUrl; ?>assets/js/main.js"></script>
</body>
</html>

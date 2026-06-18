<?php
require_once __DIR__ . '/../core/init.php';
require_once __DIR__ . '/admin-auth.php';

$pageTitle = 'الطلبات - لوحة التحكم';
$orderModel = new Order();
$currentUser = currentUser();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        flash('error', 'خطأ: رمز الأمان غير صحيح');
    } else {
        $order_id = (int)$_POST['order_id'];
        $new_status = $_POST['status'];
        $valid_statuses = ['pending','processing','shipped','delivered','cancelled'];
        if (in_array($new_status, $valid_statuses)) {
            if ($orderModel->updateStatus($order_id, $new_status)) {
                flash('success', 'تم تحديث حالة الطلب بنجاح');
            } else {
                flash('error', 'حدث خطأ أثناء التحديث');
            }
        }
    }
    redirect($baseUrl . 'admin/orders.php');
}

$orders = $orderModel->getAll(100, 0);
$statuses = [
    'pending' => 'قيد الانتظار',
    'processing' => 'قيد التجهيز',
    'shipped' => 'تم الشحن',
    'delivered' => 'تم التسليم',
    'cancelled' => 'ملغي'
];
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
            <a href="<?php echo $baseUrl; ?>admin/orders.php" class="active"><i class="fas fa-shopping-cart"></i> الطلبات</a>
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
        <h1>📋 طلبات الشراء الواردة</h1>
        <p>عرض وإدارة جميع الطلبات من المكتبات الصغيرة</p>
    </div>

    <?php if ($message = flash('success')): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($message = flash('error')): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h2>لا توجد طلبات بعد</h2>
            <p>عندما تقوم مكتبات صغيرة بشراء منتجات، ستظهر طلباتها هنا</p>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <?php
            $items = $orderModel->getById($order['id']);
            $customer = $userModel->getById($order['user_id']);
            ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <div class="order-number">📋 الطلب #<?php echo htmlspecialchars($order['order_number']); ?></div>
                        <div class="order-date">📅 <?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></div>
                        <div style="margin-top: 5px; font-size: 0.9rem; color: var(--text-light);">
                            👤 <strong>المكتبة:</strong> <?php echo htmlspecialchars($customer['store_name'] ?? $customer['username'] ?? 'غير معروف'); ?>
                        </div>
                        <div style="font-size: 0.9rem; color: var(--text-light);">
                            📞 <?php echo htmlspecialchars($order['phone']); ?>
                        </div>
                        <div style="font-size: 0.9rem; color: var(--text-light);">
                            📍 <?php echo htmlspecialchars($order['shipping_address']); ?>
                        </div>
                        <?php if ($order['notes']): ?>
                            <div style="font-size: 0.9rem; color: var(--text-light); margin-top: 3px;">
                                💬 <?php echo htmlspecialchars($order['notes']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 10px; align-items: flex-end;">
                        <form method="POST" action="" style="display: flex; gap: 8px; align-items: center;">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="update_status" value="1">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <select name="status" onchange="this.form.submit()" style="padding: 6px 12px; border-radius: 50px; font-size: 0.85rem; font-weight: 600; border: 2px solid var(--border); font-family: 'Tajawal', sans-serif;">
                                <?php foreach ($statuses as $key => $label): ?>
                                    <option value="<?php echo $key; ?>" <?php echo $order['status'] == $key ? 'selected' : ''; ?>>
                                        <?php echo $label; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                        <span class="order-status status-<?php echo $order['status']; ?>">
                            <?php echo $statuses[$order['status']] ?? $order['status']; ?>
                        </span>
                        <div class="order-total"><?php echo number_format($order['total'], 2); ?> ل.س جديدة</div>
                    </div>
                </div>

                <div class="order-items-list">
                    <strong style="font-size: 0.9rem; color: var(--text-light); margin-bottom: 10px; display: block;">📚 المنتجات المطلوبة:</strong>
                    <?php foreach ($items as $item): ?>
                        <div class="order-item-row">
                            <span><?php echo htmlspecialchars($item['product_name'] ?? 'منتج محذوف'); ?> × <?php echo $item['quantity']; ?></span>
                            <span style="font-weight: 600;"><?php echo number_format($item['price'] * $item['quantity'], 2); ?> ل.س جديدة</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>
</main>

<script src="<?php echo $baseUrl; ?>assets/js/main.js"></script>
</body>
</html>

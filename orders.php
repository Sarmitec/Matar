<?php
require_once __DIR__ . '/core/init.php';

if (!isLoggedIn()) {
    redirect($baseUrl . 'login.php');
}

$pageTitle = 'طلباتي - مكتبة مطر';

$user_id = $_SESSION['user_id'];
$userModel = new User();
$user = $userModel->getById($user_id);
$orderModel = new Order();

$orders = $orderModel->getByUser($user_id, 50, 0);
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
    <?php require_once __DIR__ . '/core/includes/header.php'; ?>

    <div class="breadcrumb">
        <div class="container">
            <a href="<?php echo $baseUrl; ?>home.php">الرئيسية</a>
            <span>/</span>
            <span class="current">طلباتي</span>
        </div>
    </div>

    <section class="orders-section">
        <div class="container">
            <div class="section-title">
                <h2>📦 طلباتي</h2>
                <p>عرض جميع طلباتك السابقة</p>
            </div>

            <?php if ($message = flash('success')): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if (empty($orders)): ?>
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h2>لا توجد طلبات بعد</h2>
                    <p>ابدأ بتصفح المنتجات واطلب أول طلب لك!</p>
                    <a href="<?php echo $baseUrl; ?>products.php" class="btn btn-primary mt-20"><i class="fas fa-shopping-cart"></i> تصفح المنتجات</a>
                </div>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-number">📋 الطلب #<?php echo htmlspecialchars($order['order_number']); ?></div>
                                <div class="order-date">📅 <?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></div>
                            </div>
                            <div class="flex-between" style="gap:15px; flex-wrap: wrap;">
                                <span class="order-status status-<?php echo $order['status']; ?>">
                                    <?php
                                    $statuses = [
                                        'pending' => 'قيد الانتظار',
                                        'processing' => 'قيد التجهيز',
                                        'shipped' => 'تم الشحن',
                                        'delivered' => 'تم التسليم',
                                        'cancelled' => 'ملغي'
                                    ];
                                    echo $statuses[$order['status']] ?? $order['status'];
                                    ?>
                                </span>
                                <div class="order-total"><?php echo number_format($order['total'], 2); ?> ل.س جديدة</div>
                            </div>
                        </div>

                        <?php
                        $items = $orderModel->getById($order['id'], $user_id);
                        foreach ($items as $item):
                        ?>
                            <div class="order-item-row">
                                <span>📚 <?php echo htmlspecialchars($item['product_name'] ?? 'منتج محذوف'); ?> × <?php echo $item['quantity']; ?></span>
                                <span><?php echo number_format($item['price'] * $item['quantity'], 2); ?> ل.س جديدة</span>
                            </div>
                        <?php endforeach; ?>

                        <div class="order-item-row" style="margin-top: 10px; font-weight: 600; padding-top: 10px; border-top: 2px solid var(--primary);">
                            <span>العنوان:</span>
                            <span><?php echo htmlspecialchars($order['shipping_address']); ?></span>
                        </div>
                        <?php if ($order['phone']): ?>
                            <div class="order-item-row">
                                <span>الهاتف:</span>
                                <span><?php echo htmlspecialchars($order['phone']); ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ($order['notes']): ?>
                            <div class="order-item-row">
                                <span>ملاحظات:</span>
                                <span><?php echo htmlspecialchars($order['notes']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <?php require_once __DIR__ . '/core/includes/footer.php'; ?>
</body>
</html>

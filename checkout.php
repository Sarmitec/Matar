<?php
require_once __DIR__ . '/core/init.php';

$pageTitle = 'إتمام الطلب - مكتبة مطر';

if (!isLoggedIn()) {
    redirect($baseUrl . 'login.php');
}

$cartItems = $cart->getItems();
if (empty($cartItems)) {
    redirect($baseUrl . 'products.php');
}

$cartTotal = $cart->getTotal();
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
</head>
<body>
    <?php require_once __DIR__ . '/core/includes/header.php'; ?>

    <div class="breadcrumb">
        <div class="container">
            <a href="<?php echo $baseUrl; ?>home.php">الرئيسية</a>
            <span>/</span>
            <a href="<?php echo $baseUrl; ?>cart.php">سلة المشتريات</a>
            <span>/</span>
            <span class="current">إتمام الشراء</span>
        </div>
    </div>

    <section class="checkout-section">
        <div class="container">
            <div class="section-title">
                <h2>📦 إتمام الطلب</h2>
                <p>أدخل بيانات التوصيل لإتمام عملية الشراء</p>
            </div>

            <?php if ($message = flash('error')): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo $baseUrl; ?>checkout-process.php">
                <?php echo csrf_field(); ?>

                <div class="checkout-grid">
                    <div class="checkout-form-wrap">
                        <h3 style="margin-bottom: 20px; color: var(--primary);">بيانات التوصيل</h3>

                        <div class="form-group">
                            <label for="phone">رقم الهاتف <span style="color: var(--accent);">*</span></label>
                            <input type="tel" id="phone" name="phone" placeholder="05xxxxxxxx" required value="<?php echo htmlspecialchars($currentUser['phone'] ?? ''); ?>">
                        </div>

                        <div class="form-group">
                            <label for="shipping_address">عنوان التوصيل <span style="color: var(--accent);">*</span></label>
                            <textarea id="shipping_address" name="shipping_address" placeholder="المدينة، الحي، الشارع، رقم العمارة..." required><?php echo htmlspecialchars($currentUser['address'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="notes">ملاحظات إضافية</label>
                            <textarea id="notes" name="notes" placeholder="أي ملاحظات إضافية للطلب..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block" style="font-size: 1.1rem; padding: 15px;">
                            <i class="fas fa-check-circle"></i> تأكيد الطلب
                        </button>
                    </div>

                    <div class="order-summary-wrap">
                        <h3>ملخص الطلب</h3>
                        <?php foreach ($cartItems as $item): ?>
                            <div class="summary-item">
                                <span><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?></span>
                                <span><?php echo number_format($item['subtotal'], 2); ?> ل.س جديدة</span>
                            </div>
                        <?php endforeach; ?>
                        <div class="summary-total">
                            <span>المجموع الكلي:</span>
                            <span class="value"><?php echo number_format($cartTotal, 2); ?> ل.س جديدة</span>
                        </div>
                        <p style="font-size: 0.8rem; color: var(--text-light); margin-top: 15px;">
                            <i class="fas fa-info-circle"></i> سيتم التواصل معك لتأكيد الطلب. التوصيل يحدد حسب العنوان.
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <?php require_once __DIR__ . '/core/includes/footer.php'; ?>
</body>
</html>

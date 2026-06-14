<?php
require_once __DIR__ . '/core/init.php';

$pageTitle = 'سلة المشتريات - مكتبة مطر';

if (!isLoggedIn()) {
    redirect($baseUrl . 'login.php');
}

$cartItems = $cart->getItems();
$cartTotal = $cart->getTotal();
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
            <span class="current">سلة المشتريات</span>
        </div>
    </div>

    <section class="cart-section">
        <div class="container">
            <div class="section-title">
                <h2>🛒 سلة المشتريات</h2>
                <p>لديك <?php echo count($cartItems); ?> منتج في السلة</p>
            </div>

            <?php if (empty($cartItems)): ?>
                <div class="cart-empty">
                    <i class="fas fa-shopping-cart"></i>
                    <h2>سلة المشتريات فارغة</h2>
                    <p>لم تقم بإضافة أي منتجات بعد. ابدأ تصفح المنتجات الآن!</p>
                    <a href="<?php echo $baseUrl; ?>products.php" class="btn btn-primary"><i class="fas fa-shopping-bag"></i> تصفح المنتجات</a>
                </div>
            <?php else: ?>
                <div class="cart-table-wrap">
                    <form method="POST" action="<?php echo $baseUrl; ?>cart-update.php" id="cartUpdateForm">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>المنتج</th>
                                    <th>السعر</th>
                                    <th>الكمية</th>
                                    <th>المجموع</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                    <tr data-product-id="<?php echo $item['product_id']; ?>">
                                        <td>
                                            <div class="cart-item-info">
                                                <div class="cart-item-image">
                                                    <?php if ($item['image']): ?>
                                                        <img src="<?php echo $baseUrl; ?>uploads/products/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'fas fa-book\'></i>';">
                                                    <?php else: ?>
                                                        <i class="fas fa-book"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <span class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                                            </div>
                                        </td>
                                        <td class="cart-item-price"><?php echo number_format($item['price'], 2); ?> ل.س جديدة</td>
                                        <td>
                    <div class="quantity-control">
                        <button type="button" onclick="updateQty(<?php echo $item['product_id']; ?>, -1)">−</button>
                        <input type="text" value="<?php echo $item['quantity']; ?>" readonly id="qty-<?php echo $item['product_id']; ?>">
                        <button type="button" onclick="updateQty(<?php echo $item['product_id']; ?>, 1)">+</button>
                    </div>
                                        </td>
                                        <td class="cart-item-price cart-item-subtotal"><?php echo number_format($item['subtotal'], 2); ?> ل.س جديدة</td>
                                        <td>
                                            <a href="<?php echo $baseUrl; ?>cart-remove.php?id=<?php echo $item['product_id']; ?>" class="btn btn-outline btn-sm" onclick="return confirm('حذف المنتج من السلة؟')" title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </form>
                </div>

                <div class="cart-summary">
                    <div class="cart-summary-row">
                        <span class="label">عدد المنتجات:</span>
                        <span class="value" id="cartItemsCount"><?php echo count($cartItems); ?> منتج</span>
                    </div>
                    <div class="cart-summary-row">
                        <span class="label">المجموع الفرعي:</span>
                        <span class="value" id="cartTotal"><?php echo number_format($cartTotal, 2); ?> ل.س جديدة</span>
                    </div>
                    <div class="cart-summary-row">
                        <span class="label">التوصيل:</span>
                        <span class="value">يحدد عند الإرسال</span>
                    </div>
                    <div class="cart-summary-row">
                        <span class="label">المجموع الكلي:</span>
                        <span class="value" id="cartTotalFinal"><?php echo number_format($cartTotal, 2); ?> ل.س جديدة</span>
                    </div>
                </div>

                <div class="flex-between mt-30" style="justify-content: flex-end; gap: 15px;">
                    <a href="<?php echo $baseUrl; ?>products.php" class="btn btn-outline"><i class="fas fa-arrow-right"></i> متابعة التسوق</a>
                    <a href="<?php echo $baseUrl; ?>checkout.php" class="btn btn-primary" style="font-size: 1.05rem;"><i class="fas fa-credit-card"></i> إتمام الشراء</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
    function updateQty(productId, direction) {
        const qtyInput = document.getElementById('qty-' + productId);
        const currentQty = parseInt(qtyInput.value);
        const newQty = currentQty + direction;

        if (newQty <= 0) {
            if (!confirm('حذف المنتج من السلة؟')) return;
        }

        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('quantity', newQty);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '<?php echo $baseUrl; ?>cart-update.php', true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.onload = function() {
            if (xhr.status === 200) {
                try {
                    const data = JSON.parse(xhr.responseText);
                    if (data.success) {
                        updateCartUI(productId, data);
                    }
                } catch (e) {
                    window.location.href = '<?php echo $baseUrl; ?>cart.php';
                }
            }
        };
        xhr.onerror = function() {
            window.location.href = '<?php echo $baseUrl; ?>cart.php';
        };
        xhr.send(formData);
    }

    function updateCartUI(productId, data) {
        const row = document.querySelector('tr[data-product-id="' + productId + '"]');
        const qtyInput = document.getElementById('qty-' + productId);

        if (!qtyInput) return;

        if (data.removed) {
            if (row) {
                row.remove();
            }
            if (data.empty) {
                window.location.reload();
                return;
            }
        } else {
            qtyInput.value = data.currentQty;
            const subtotalCell = row ? row.querySelector('.cart-item-subtotal') : null;
            if (subtotalCell) {
                subtotalCell.textContent = parseFloat(data.subtotal).toFixed(2) + ' ل.س جديدة';
            }
        }

        const cartItemsCountEl = document.getElementById('cartItemsCount');
        if (cartItemsCountEl) {
            cartItemsCountEl.textContent = data.cartItemsCount + ' منتج';
        }

        const cartTotalEl = document.getElementById('cartTotalFinal');
        if (cartTotalEl) {
            cartTotalEl.textContent = parseFloat(data.cartTotal).toFixed(2) + ' ل.س جديدة';
        }
    }
    </script>

    <?php require_once __DIR__ . '/core/includes/footer.php'; ?>
</body>
</html>

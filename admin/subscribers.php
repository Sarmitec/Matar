<?php
require_once __DIR__ . '/../core/init.php';
require_once __DIR__ . '/admin-auth.php';

if (!isLoggedIn() || !$userModel->isAdmin()) {
    redirect($baseUrl . 'login.php');
}

$pageTitle = 'المشتركين - لوحة التحكم';
$subscribers = $userModel->getAll(500, 0);
$totalSubscribers = $userModel->countAll();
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
        .role-badge {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .role-admin { background: #e8daef; color: #6c3483; }
        .role-store { background: #eaf5ff; color: #2980b9; }
        .role-customer { background: #eaecee; color: #34495e; }
        .role-select {
            padding: 4px 8px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            font-family: 'Tajawal', sans-serif;
            font-size: 0.85rem;
            background: var(--white);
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
            <a href="<?php echo $baseUrl; ?>admin/products.php"><i class="fas fa-boxes"></i> المنتجات</a>
            <a href="<?php echo $baseUrl; ?>admin/add-product.php"><i class="fas fa-plus-circle"></i> إضافة منتج</a>
            <a href="<?php echo $baseUrl; ?>admin/orders.php"><i class="fas fa-shopping-cart"></i> الطلبات</a>
            <a href="<?php echo $baseUrl; ?>admin/subscribers.php" class="active"><i class="fas fa-users"></i> المشتركين</a>
            <a href="<?php echo $baseUrl; ?>admin/inventory.php"><i class="fas fa-warehouse"></i> المخزون</a>
            <a href="<?php echo $baseUrl; ?>home.php" target="_blank"><i class="fas fa-store"></i> المتجر</a>
            <a href="<?php echo $baseUrl; ?>logout.php" style="background: rgba(231,76,60,0.2);"><i class="fas fa-sign-out-alt"></i> خروج</a>
        </nav>
    </div>
</header>

<main>
<div class="container admin-content">

    <div class="page-header" style="margin-bottom: 30px;">
        <h1>👥 المشتركين</h1>
        <p>إدارة جميع المشتركين في منصة مطر</p>
    </div>

    <?php if ($message = flash('success')): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($message = flash('error')): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <h3><?php echo $totalSubscribers; ?></h3>
                <p>إجمالي المشتركين</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(108,52,157,0.1); color: #6c3483;"><i class="fas fa-user-shield"></i></div>
            <div class="stat-info">
                <h3><?php echo count(array_filter($subscribers, fn($u) => $u['role'] === 'admin')); ?></h3>
                <p>المشرفون</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(41,128,180,0.1); color: #2980b9;"><i class="fas fa-store"></i></div>
            <div class="stat-info">
                <h3><?php echo count(array_filter($subscribers, fn($u) => $u['role'] === 'store')); ?></h3>
                <p>المتاجر</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(127,140,141,0.1); color: #34495e;"><i class="fas fa-user"></i></div>
            <div class="stat-info">
                <h3><?php echo count(array_filter($subscribers, fn($u) => $u['role'] === 'customer')); ?></h3>
                <p>العملاء</p>
            </div>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>نوع الحساب</th>
                    <th>اسم المتجر</th>
                    <th>الهاتف</th>
                    <th>العنوان</th>
                    <th>تاريخ التسجيل</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subscribers as $subscriber): ?>
                    <tr>
                        <td><?php echo $subscriber['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($subscriber['username']); ?></strong></td>
                        <td><?php echo htmlspecialchars($subscriber['email']); ?></td>
                        <td>
                            <?php
                            $role = $subscriber['role'];
                            $roleClass = 'role-' . $role;
                            $roleText = [
                                'admin' => 'مشرف',
                                'store' => 'متجر',
                                'customer' => 'عميل'
                            ][$role] ?? $role;
                            ?>
                            <span class="role-badge <?php echo $roleClass; ?>"><?php echo $roleText; ?></span>
                        </td>
                        <td><?php echo htmlspecialchars($subscriber['store_name'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($subscriber['phone'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($subscriber['address'] ?? '-'); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($subscriber['created_at'])); ?></td>
                        <td>
                            <div class="btn-group">
                                <form method="POST" action="<?php echo $baseUrl; ?>admin/update-role.php" style="display: inline-flex; align-items: center; gap: 5px;">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="user_id" value="<?php echo $subscriber['id']; ?>">
                                    <select name="role" class="role-select" onchange="confirmRoleChange(this)">
                                        <option value="admin" <?php echo $role === 'admin' ? 'selected' : ''; ?>>مشرف</option>
                                        <option value="store" <?php echo $role === 'store' ? 'selected' : ''; ?>>متجر</option>
                                        <option value="customer" <?php echo $role === 'customer' ? 'selected' : ''; ?>>عميل</option>
                                    </select>
                                </form>
                                <a href="<?php echo $baseUrl; ?>admin/delete-subscriber.php?id=<?php echo $subscriber['id']; ?>" 
                                   class="btn btn-outline btn-sm" 
                                   style="border-color: #e74c3c; color: #e74c3c;"
                                   onclick="return confirm('حذف هذا المشترك نهائياً؟')">
                                    <i class="fas fa-trash"></i> حذف
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($subscribers)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px; color: var(--text-light);">
                            <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                            لا يوجد مشتركون بعد
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</main>

<script>
function confirmRoleChange(select) {
    if (confirm('هل تريد تغيير دور هذا المشترك؟')) {
        select.form.submit();
    } else {
        select.selectedIndex = select.dataset.previous || 0;
    }
}
document.querySelectorAll('.role-select').forEach(select => {
    select.addEventListener('focus', function() {
        this.dataset.previous = this.selectedIndex;
    });
});
</script>
<script src="<?php echo $baseUrl; ?>assets/js/main.js"></script>
</body>
</html>
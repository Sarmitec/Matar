<?php
require_once __DIR__ . '/core/init.php';

if (!isLoggedIn()) {
    redirect($baseUrl . 'login.php');
}

$pageTitle = 'الملف الشخصي - مكتبة مطر';

$currentUser = currentUser();
$success = '';
$error = '';

$userModel = new User();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = 'رمز الأمان غير صحيح';
    } else {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $store_name = trim($_POST['store_name']);
        $phone = trim($_POST['phone']);
        $address = trim($_POST['address']);
        $new_password = $_POST['new_password'];

        $sql = "UPDATE users SET username = :username, email = :email, store_name = :store_name, phone = :phone, address = :address WHERE id = :id";
        $stmt = $db->getConnection()->prepare($sql);
        $ok = $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':store_name' => $store_name,
            ':phone' => $phone,
            ':address' => $address,
            ':id' => $currentUser['id']
        ]);

        if ($ok) {
            if (!empty($new_password)) {
                if (strlen($new_password) < 6) {
                    $error = 'كلمة المرور الجديدة قصيرة جداً (6 أحرف على الأقل)';
                } else {
                    $db->getConnection()->prepare("UPDATE users SET password = :password WHERE id = :id")
                        ->execute([':password' => password_hash($new_password, PASSWORD_DEFAULT), ':id' => $currentUser['id']]);
                    $success = 'تم تحديث كلمة المرور بنجاح';
                }
            }
            if (empty($error)) $success = 'تم تحديث البيانات بنجاح';
        } else {
            $error = 'حدث خطأ، حاول مرة أخرى';
        }

        if (empty($error)) {
            $_SESSION['username'] = $username;
            redirect($baseUrl . 'profile.php');
        }
    }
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
</head>
<body>
    <?php require_once __DIR__ . '/core/includes/header.php'; ?>

    <div class="page-header">
        <div class="container">
            <h1>⚙️ الملف الشخصي</h1>
            <p>إدارة بيانات حسابك</p>
        </div>
    </div>

    <div class="container">
        <div class="profile-section">
            <h2>تعديل البيانات</h2>

            <?php if ($success): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="store_name">اسم المكتبة</label>
                    <input type="text" id="store_name" name="store_name" value="<?php echo htmlspecialchars($currentUser['store_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="username">اسم المستخدم</label>
                    <input type="text" id="username" name="username" required value="<?php echo htmlspecialchars($currentUser['username']); ?>">
                </div>
                <div class="form-group">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($currentUser['email']); ?>">
                </div>
                <div class="form-group">
                    <label for="phone">رقم الهاتف</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($currentUser['phone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="address">العنوان</label>
                    <textarea id="address" name="address"><?php echo htmlspecialchars($currentUser['address'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="new_password">كلمة المرور الجديدة (اتركه فارغاً لعدم التغيير)</label>
                    <input type="password" id="new_password" name="new_password" placeholder="6 أحرف أو أكثر" minlength="6">
                </div>
                <button type="submit" class="btn btn-primary btn-block" style="margin-top: 10px;">
                    <i class="fas fa-save"></i> حفظ التغييرات
                </button>
            </form>

            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border);">
                <a href="<?php echo $baseUrl; ?>orders.php" class="btn btn-outline btn-block mb-20"><i class="fas fa-box"></i> عرض طلباتي</a>
                <a href="<?php echo $baseUrl; ?>logout.php" class="btn btn-outline btn-block" style="border-color: #e74c3c; color: #e74c3c;"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/core/includes/footer.php'; ?>
</body>
</html>

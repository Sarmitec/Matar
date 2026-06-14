<?php
require_once __DIR__ . '/core/init.php';

if (isLoggedIn()) {
    redirect($baseUrl . 'home.php');
}

$pageTitle = 'تسجيل متجر جديد - مكتبة مطر';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = 'رمز الأمان غير صحيح';
    } else {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $store_name = trim($_POST['store_name']);
        $phone = trim($_POST['phone']);
        $address = trim($_POST['address']);
        $role = 'store';

        if (empty($username) || empty($email) || empty($password) || empty($store_name) || empty($phone)) {
            $error = 'جميع الحقول المطلوبة يجب تعبئتها';
        } elseif ($password !== $confirm_password) {
            $error = 'كلمة المرور وتأكيدها غير متطابقتين';
        } elseif (strlen($password) < 6) {
            $error = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'البريد الإلكتروني غير صحيح';
        } else {
            $exists = $db->getConnection()->prepare("SELECT id FROM users WHERE email = :email OR username = :username");
            $exists->execute([':email' => $email, ':username' => $username]);
            if ($exists->rowCount() > 0) {
                $error = 'البريد الإلكتروني أو اسم المستخدم مسجل مسبقاً';
            } else {
                $success = $userModel->register([
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                    'role' => $role,
                    'store_name' => $store_name,
                    'phone' => $phone,
                    'address' => $address
                ]);

                if ($success) {
                    flash('success', 'تم إنشاء الحساب بنجاح! يمكنك تسجيل الدخول الآن.');
                    redirect($baseUrl . 'login.php');
                } else {
                    $error = 'حدث خطأ، حاول مرة أخرى';
                }
            }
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
            <h1>أنشئ متجرك الآن</h1>
            <p>انضم إلى عائلة مكتبة مطر واستفد من أسعار الجملة</p>
        </div>
    </div>

    <div class="container">
        <div class="form-section" style="max-width: 550px;">
            <h2>📝 تسجيل متجر جديد</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="store_name">اسم المكتبة <span style="color: var(--accent);">*</span></label>
                    <input type="text" id="store_name" name="store_name" required placeholder="مثال: مكتبة النور" value="<?php echo isset($_POST['store_name']) ? htmlspecialchars($_POST['store_name']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="username">اسم المستخدم <span style="color: var(--accent);">*</span></label>
                    <input type="text" id="username" name="username" required placeholder="اسم المستخدم" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="email">البريد الإلكتروني <span style="color: var(--accent);">*</span></label>
                    <input type="email" id="email" name="email" required placeholder="example@matar.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="phone">رقم الهاتف <span style="color: var(--accent);">*</span></label>
                    <input type="tel" id="phone" name="phone" required placeholder="05xxxxxxxx" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="address">العنوان</label>
                    <textarea id="address" name="address" placeholder="المدينة، الحي..."><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="password">كلمة المرور <span style="color: var(--accent);">*</span></label>
                    <input type="password" id="password" name="password" required placeholder="6 أحرف على الأقل" minlength="6">
                </div>

                <div class="form-group">
                    <label for="confirm_password">تأكيد كلمة المرور <span style="color: var(--accent);">*</span></label>
                    <input type="password" id="confirm_password" name="confirm_password" required placeholder="أعد كتابة كلمة المرور" minlength="6">
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="font-size: 1.05rem; margin-top: 10px;">
                    <i class="fas fa-store"></i> إنشاء الحساب
                </button>
            </form>

            <div class="form-footer">
                لديك حساب بالفعل؟ <a href="<?php echo $baseUrl; ?>login.php">سجل دخولك هنا</a>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/core/includes/footer.php'; ?>
</body>
</html>

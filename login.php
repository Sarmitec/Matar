<?php
require_once __DIR__ . '/core/init.php';

if (isLoggedIn()) {
    redirect($baseUrl . 'home.php');
}

$pageTitle = 'تسجيل الدخول - مكتبة مطر';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = 'رمز الأمان غير صحيح';
    } else {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        $user = $userModel->login($email, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['username'] = $user['username'];

            if ($user['role'] == 'admin') {
                redirect($baseUrl . 'admin/dashboard.php');
            } elseif ($user['role'] == 'store') {
                redirect($baseUrl . 'orders.php');
            } else {
                redirect($baseUrl . 'home.php');
            }
        } else {
            $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة';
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
            <h1>تسجيل الدخول</h1>
            <p>أدخل بياناتك للوصول إلى حسابك</p>
        </div>
    </div>

    <div class="container">
        <div class="form-section">
            <h2>مرحباً بعودتك ✨</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" required placeholder="example@matar.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="password">كلمة المرور</label>
                    <input type="password" id="password" name="password" required placeholder="كلمة المرور" minlength="6">
                </div>
                <button type="submit" class="btn btn-primary btn-block" style="margin-top: 10px;">
                    <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                </button>
            </form>

            <div class="form-footer">
                ليس لديك حساب؟ <a href="<?php echo $baseUrl; ?>register.php">أنشئ متجرك الآن</a>
            </div>

            <div class="form-footer" style="margin-top: 5px;">
                <a href="<?php echo $baseUrl; ?>home.php"><i class="fas fa-arrow-right"></i> العودة للرئيسية</a>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/core/includes/footer.php'; ?>
</body>
</html>

<?php
require_once __DIR__ . '/../core/init.php';
require_once __DIR__ . '/admin-auth.php';

$pageTitle = 'إضافة منتج جديد - مكتبة مطر';
$productModel = new Product();
$categories = $productModel->getAllCategories();
$currentUser = currentUser();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = 'خطأ: رمز الأمان غير صحيح';
    } else {
        $name = trim($_POST['name']);
        $slug = trim($_POST['slug']);
        $description = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $stock = (int)$_POST['stock'];
        $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $featured = isset($_POST['featured']) ? 1 : 0;
        $active = isset($_POST['active']) ? 1 : 1;

        if (empty($name) || empty($slug) || $price <= 0) {
            $error = 'يرجى ملء الحقول المطلوبة (الاسم، الرابط، السعر)';
        } else {
            $image = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $allowed = ['jpg','jpeg','png','gif','webp'];
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, $allowed)) {
                    $newName = uniqid() . '.' . $ext;
                    $dest = __DIR__ . '/../../uploads/products/' . $newName;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                        $image = $newName;
                    }
                }
            }

            $result = $productModel->create([
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'price' => $price,
                'stock' => $stock,
                'category_id' => $category_id,
                'image' => $image,
                'featured' => $featured,
                'active' => $active
            ]);

            if ($result) {
                flash('success', 'تمت إضافة المنتج بنجاح!');
                redirect($baseUrl . 'admin/dashboard.php');
            } else {
                $error = 'حدث خطأ أثناء الإضافة';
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

<header class="admin-header">
    <div class="container">
        <a href="<?php echo $baseUrl; ?>admin/dashboard.php" class="logo">
            <span class="logo-icon"><i class="fas fa-cogs"></i></span>
            <span>لوحة تحكم <strong>مطر</strong></span>
        </a>
        <nav class="admin-nav">
            <a href="<?php echo $baseUrl; ?>admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> الرئيسية</a>
            <a href="<?php echo $baseUrl; ?>admin/products.php"><i class="fas fa-boxes"></i> المنتجات</a>
            <a href="<?php echo $baseUrl; ?>admin/add-product.php" class="active"><i class="fas fa-plus-circle"></i> إضافة منتج</a>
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
        <h1>➕ إضافة منتج جديد</h1>
        <p>أضف كتاباً جديداً لمتجر مكتبة مطر</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-section" style="max-width: 700px; margin: 0 auto 50px;">
        <form method="POST" action="" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label for="name">اسم المنتج <span style="color: var(--accent);">*</span></label>
                <input type="text" id="name" name="name" required placeholder="مثال: كتاب الأب الغني" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="slug">رابط المنتج (إنجليزي بدون مسافات) <span style="color: var(--accent);">*</span></label>
                <input type="text" id="slug" name="slug" required placeholder="مثال: rich-father-book" value="<?php echo isset($_POST['slug']) ? htmlspecialchars($_POST['slug']) : ''; ?>">
                <p class="form-text">يستخدم في رابط الصفحة، استخدم حروف إنجليزية وأرقام وشرطات فقط</p>
            </div>

            <div class="form-group">
                <label for="description">وصف المنتج</label>
                <textarea id="description" name="description" placeholder="وصف مختصر للمنتج..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="price">السعر (ل.س جديدة) <span style="color: var(--accent);">*</span></label>
                    <input type="number" id="price" name="price" required step="0.01" min="0" placeholder="0.00" value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="stock">الكمية في المخزون</label>
                    <input type="number" id="stock" name="stock" min="0" placeholder="0" value="<?php echo isset($_POST['stock']) ? htmlspecialchars($_POST['stock']) : '0'; ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="category_id">التصنيف</label>
                <select id="category_id" name="category_id">
                    <option value="">-- اختر التصنيف --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="image">صورة المنتج</label>
                <input type="file" id="image" name="image" accept="image/*">
                <p class="form-text">صيغ مدعومة: JPG, PNG, GIF, WebP — الحجم الموصى به: 500×500 بكسل</p>
            </div>

            <div style="display: flex; gap: 25px; flex-wrap: wrap; margin-bottom: 20px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="featured" <?php echo (isset($_POST['featured']) || !isset($_POST['name'])) ? 'checked' : ''; ?>>
                    <strong>منتج مميز</strong> (يظهر في الصفحة الرئيسية)
                </label>
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="active" checked>
                    <strong>نشط</strong> (يظهر للعملاء)
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="font-size: 1.05rem; padding: 14px;">
                <i class="fas fa-save"></i> حفظ المنتج
            </button>
        </form>
    </div>

</div>
</main>

<script src="<?php echo $baseUrl; ?>assets/js/main.js"></script>
</body>
</html>

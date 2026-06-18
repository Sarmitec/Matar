<?php
require_once __DIR__ . '/../core/init.php';
require_once __DIR__ . '/admin-auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'طريقة غير مسموحة']);
    exit;
}

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    echo json_encode(['success' => false, 'message' => 'خطأ: رمز الأمان غير صحيح']);
    exit;
}

$action = $_POST['action'] ?? '';
$product_id = (int)($_POST['product_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 0);
$notes = trim($_POST['notes'] ?? '');

if (!$product_id || !$quantity || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'يرجى ملء جميع الحقول المطلوبة بشكل صحيح']);
    exit;
}

$inventoryModel = new Inventory();
$productModel = new Product();
$product = $productModel->getById($product_id);

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'المنتج غير موجود']);
    exit;
}

$success = false;
$message = '';

switch ($action) {
    case 'restock':
        $quantity = (int)$_POST['quantity'];
        $sql = "UPDATE products SET stock = stock + :quantity, last_restock_date = CURDATE() WHERE id = :id";
        $stmt = $db->prepare($sql);
        $success = $stmt->execute([':quantity' => $quantity, ':id' => $product_id]);

        if ($success) {
            $stockAfter = $product['stock'] + $quantity;
            $stmt = $db->prepare("INSERT INTO inventory_log 
                    (product_id, type, quantity, stock_before, stock_after, notes, created_by) 
                    VALUES (:pid, 'restock', :qty, :before, :after, :notes, :uid)");
            $success = $stmt->execute([
                'pid' => $product_id,
                'qty' => $quantity,
                'before' => $product['stock'],
                'after' => $stockAfter,
                'notes' => $notes ?: 'إضافة يدوية للمخزون',
                'uid' => $_SESSION['user_id']
            ]);
        }
        $message = $success ? "تم إضافة {$quantity} نسخة بنجاح" : 'حدث خطأ أثناء العملية';
        break;

    case 'withdraw':
        if ($product['stock'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'الكمية المطلوبة للسحب أكبر من المخزون المتاح']);
            exit;
        }

        $newStock = $product['stock'] - $quantity;
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();

        try {
            $sql = "UPDATE products SET stock = :stock WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':stock' => $newStock,
                ':id' => $product_id
            ]);

            $sql = "INSERT INTO inventory_log 
                    (product_id, type, quantity, stock_before, stock_after, notes, created_by) 
                    VALUES (:product_id, 'withdrawal', :quantity, :stock_before, :stock_after, :notes, :created_by)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':product_id' => $product_id,
                ':quantity' => -$quantity,
                ':stock_before' => $product['stock'],
                ':stock_after' => $newStock,
                ':notes' => $notes ?: 'سحب يدوي من المخزون',
                ':created_by' => $_SESSION['user_id'] ?? null
            ]);

            $db->commit();
            $success = true;
            $message = "تم سحب $quantity نسخة من \"{$product['name']}\" بنجاح";
        } catch (Exception $e) {
            $db->rollBack();
            $message = 'حدث خطأ أثناء العملية';
        }
        break;

    case 'waste':
        if ($product['stock'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'الكمية المطلوبة للتسجيل كتالف أكبر من المخزون المتاح']);
            exit;
        }

        $newStock = $product['stock'] - $quantity;
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();

        try {
            $sql = "UPDATE products SET stock = :stock WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':stock' => $newStock,
                ':id' => $product_id
            ]);

            $sql = "INSERT INTO inventory_log 
                    (product_id, type, quantity, stock_before, stock_after, notes, created_by) 
                    VALUES (:product_id, 'waste', :quantity, :stock_before, :stock_after, :notes, :created_by)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':product_id' => $product_id,
                ':quantity' => -$quantity,
                ':stock_before' => $product['stock'],
                ':stock_after' => $newStock,
                ':notes' => $notes ?: ('تسجيل كتالف - ' . $quantity . ' نسخة'),
                ':created_by' => $_SESSION['user_id'] ?? null
            ]);

            $db->commit();
            $success = true;
            $message = "تم تسجيل $quantity نسخة كتالفة من \"{$product['name']}\"";
        } catch (Exception $e) {
            $db->rollBack();
            $message = 'حدث خطأ أثناء العملية';
        }
        break;

    case 'adjust':
        if ($product['stock'] + $quantity < 0) {
            echo json_encode(['success' => false, 'message' => 'المخزون النهائي لا يمكن أن يكون سالباً']);
            exit;
        }

        $newStock = $product['stock'] + $quantity;
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();

        try {
            $sql = "UPDATE products SET stock = :stock WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':stock' => $newStock,
                ':id' => $product_id
            ]);

            $sql = "INSERT INTO inventory_log 
                    (product_id, type, quantity, stock_before, stock_after, notes, created_by) 
                    VALUES (:product_id, 'adjustment', :quantity, :stock_before, :stock_after, :notes, :created_by)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':product_id' => $product_id,
                ':quantity' => $quantity,
                ':stock_before' => $product['stock'],
                ':stock_after' => $newStock,
                ':notes' => $notes ?: 'تعديل يدوي على المخزون',
                ':created_by' => $_SESSION['user_id'] ?? null
            ]);

            $db->commit();
            $success = true;
            $message = "تم تعديل المخزون بنجاح";
        } catch (Exception $e) {
            $db->rollBack();
            $message = 'حدث خطأ أثناء العملية';
        }
        break;

    case 'set_threshold':
        $threshold = (int)($_POST['threshold'] ?? 0);
        if ($threshold < 0) {
            echo json_encode(['success' => false, 'message' => 'الحد الأدنى يجب أن يكون صفراً أو أكثر']);
            exit;
        }

        $inventoryModel = new Inventory();
        if ($inventoryModel->updateThreshold($product_id, $threshold)) {
            $success = true;
            $message = "تم تحديث الحد الأدنى للمخزون إلى $threshold نسخة";
        } else {
            $message = 'حدث خطأ أثناء التحديث';
        }
        break;

    default:
        $message = 'عملية غير معروفة';
}

echo json_encode(['success' => $success, 'message' => $message]);

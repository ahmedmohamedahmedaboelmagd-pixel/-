<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

// مسار ملف JSON
$json_file = 'products.json'; 

// التحقق من أن الطلب هو POST ومن وجود الـ ID
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    
    $product_id_to_delete = $_POST['product_id'];

    // 1. قراءة المنتجات الحالية
    $products = [];
    if (file_exists($json_file) && filesize($json_file) > 0) {
        $json_data = file_get_contents($json_file);
        $products = json_decode($json_data, true);
        if ($products === null) {
            $products = [];
        }
    }
    
    // 2. تصفية (حذف) المنتج المطلوب
    $initial_count = count($products);
    
    // سنستخدم array_filter لإزالة المنتج الذي يتطابق الـ ID الخاص به
    $updated_products = array_filter($products, function($product) use ($product_id_to_delete) {
        return (isset($product['id']) && $product['id'] !== $product_id_to_delete);
    });

    // 3. التحقق من الحذف وإعادة كتابة الملف
    if (count($updated_products) < $initial_count) {
        // تم العثور على المنتج وحذفه.
        
        // إعادة فهرسة المصفوفة بعد الحذف
        $updated_products = array_values($updated_products);

        if (file_put_contents($json_file, json_encode($updated_products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            // نجاح الحذف
            header("Location: admin.php?status=deleted");
            exit;
        } else {
            // خطأ في الكتابة على الملف
            header("Location: admin.php?status=error");
            exit;
        }
    } else {
        // لم يتم العثور على المنتج
        header("Location: admin.php?status=error");
        exit;
    }

} else {
    // وصول غير صحيح
    header("Location: admin.php");
    exit;
}
?><?php
// process_order.php
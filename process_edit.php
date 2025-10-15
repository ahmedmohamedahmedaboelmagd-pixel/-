<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

// مسار ملف JSON
$json_file = 'products.json'; 

// التحقق من أن الطلب هو POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // جلب البيانات من الفورم
    $id = trim($_POST['id'] ?? ''); // ID المنتج الذي يتم تعديله
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    
    $secondary_image_1 = trim($_POST['secondary_image_1'] ?? '');
    $secondary_image_2 = trim($_POST['secondary_image_2'] ?? '');
    $video_url = trim($_POST['video_url'] ?? '');

    // التحقق من البيانات المطلوبة
    if (empty($id) || empty($name) || empty($category) || empty($description) || $price <= 0 || $quantity < 0 || empty($image)) {
        http_response_code(400);
        die('خطأ: يرجى ملء جميع الحقول المطلوبة بشكل صحيح.');
    }

    // 1. قراءة المنتجات الحالية
    $products = [];
    if (file_exists($json_file) && filesize($json_file) > 0) {
        $json_data = file_get_contents($json_file);
        $products = json_decode($json_data, true);
        if ($products === null) {
            $products = [];
        }
    }
    
    $found = false;
    
    // 2. تحديث بيانات المنتج
    foreach ($products as $key => $product) {
        if (isset($product['id']) && $product['id'] === $id) {
            
            // الحفاظ على البيانات غير القابلة للتعديل (مثل التقييم وتاريخ الإضافة)
            $date_added = $product['date_added'] ?? date("Y-m-d H:i:s");
            $rating = $product['rating'] ?? 4.0; 

            $products[$key] = [
                'id' => $id,
                'name' => $name,
                'category' => $category,
                'description' => $description,
                'price' => $price,
                'quantity' => $quantity,
                'image' => $image,
                
                'secondary_images' => array_filter([$secondary_image_1, $secondary_image_2]),
                'video_url' => $video_url,
                
                'rating' => $rating, 
                'date_added' => $date_added // الحفاظ على تاريخ الإضافة الأصلي
            ];
            $found = true;
            break;
        }
    }

    // 3. حفظ القائمة المحدثة
    if ($found) {
        if (file_put_contents($json_file, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            die('تم تحديث المنتج بنجاح.');
        } else {
            http_response_code(500);
            die('خطأ: فشل في حفظ البيانات إلى ملف JSON.');
        }
    } else {
        http_response_code(404);
        die('خطأ: لم يتم العثور على المنتج للتعديل.');
    }

} else {
    // وصول غير صحيح
    header("Location: admin.php");
    exit;
}
?>
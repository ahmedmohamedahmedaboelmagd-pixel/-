<?php
// تأكد من أن الدالة generateUniqueId موجودة
if (!function_exists('generateUniqueId')) {
    function generateUniqueId() {
        return uniqid();
    }
}

// مسار ملف JSON
$json_file = 'products.json'; 

// إيقاف عرض جميع الأخطاء والتحذيرات (لضمان أن رسائل PHP لا تفسد الاستجابة)
error_reporting(0);
ini_set('display_errors', 0);

// التحقق من أن الطلب هو POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // جلب البيانات الأساسية من الفورم
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 0);
    $image = trim($_POST['image'] ?? ''); // الصورة الرئيسية

    // جلب حقول الصور الثانوية (من 1 إلى 7)
    $secondary_images_array = [];
    for ($i = 1; $i <= 7; $i++) {
        $key = 'secondary_image_' . $i;
        if (!empty($_POST[$key])) {
            $secondary_images_array[] = trim($_POST[$key]);
        }
    }
    
    // جلب حقول الفيديو
    $video_url_1 = trim($_POST['video_url_1'] ?? '');
    $video_url_2 = trim($_POST['video_url_2'] ?? '');

    // جمع روابط الفيديو في مصفوفة
    $video_urls_array = array_filter([$video_url_1, $video_url_2]);


    // التحقق من البيانات المطلوبة
    if (empty($name) || empty($category) || empty($description) || $price <= 0 || $quantity < 0 || empty($image)) {
        http_response_code(400);
        die('خطأ: يرجى ملء جميع الحقول المطلوبة بشكل صحيح (الاسم، الفئة، الوصف، السعر، الكمية، الصورة الرئيسية).');
    }

    // تجهيز المنتج الجديد
    $new_product = [
        'id' => generateUniqueId(),
        'name' => $name,
        'category' => $category,
        'description' => $description,
        'price' => $price,
        'quantity' => $quantity,
        'image' => $image, // الصورة الرئيسية
        
        // حفظ الصور الثانوية (تصبح 7 صور ثانوية بالإضافة للرئيسية = 8 صور)
        'secondary_images' => $secondary_images_array,
        
        // حفظ روابط الفيديو
        'video_urls' => $video_urls_array,
        
        // قيمة تقييم افتراضية
        'rating' => 4.0,
        
        'date_added' => date('Y-m-d H:i:s')
    ];

    // قراءة المنتجات الحالية من ملف JSON
    $products = [];
    if (file_exists($json_file) && filesize($json_file) > 0) {
        $json_data = file_get_contents($json_file);
        $products = json_decode($json_data, true);
        if ($products === null) {
            $products = [];
        }
    }

    // إضافة المنتج الجديد إلى القائمة
    $products[] = $new_product;

    // حفظ القائمة المحدثة في ملف JSON
    if (file_put_contents($json_file, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
        echo 'تم حفظ المنتج بنجاح. معرف المنتج: ' . $new_product['id'];
    } else {
        http_response_code(500);
        echo 'خطأ: لم يتمكن النظام من كتابة البيانات إلى ملف products.json.';
    }

} else {
    http_response_code(405);
    echo 'خطأ: طريقة الطلب غير مدعومة.';
}
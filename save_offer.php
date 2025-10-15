<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

// الدالة المساعدة
if (!function_exists('generateUniqueId')) {
    function generateUniqueId() {
        return uniqid('offer_');
    }
}

// مسارات الملفات
$offers_file = 'offers.json'; 
$products_file = 'products.json'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $offer_title = trim($_POST['offer_title'] ?? '');
    $product_id = trim($_POST['product_id'] ?? '');
    $discount_percent = intval($_POST['discount_percent'] ?? 0);
    $end_date = trim($_POST['end_date'] ?? '');
    $offer_image = trim($_POST['offer_image'] ?? '');
    
    // التحقق من البيانات المطلوبة
    if (empty($offer_title) || empty($product_id) || $discount_percent < 1 || $discount_percent > 100 || empty($end_date)) {
        http_response_code(400);
        die('خطأ: يرجى ملء جميع الحقول المطلوبة بشكل صحيح (العنوان، معرف المنتج، نسبة الخصم، تاريخ الانتهاء).');
    }

    // 1. التحقق من وجود معرف المنتج في products.json
    $product_exists = false;
    if (file_exists($products_file) && filesize($products_file) > 0) {
        $json_data_products = file_get_contents($products_file);
        $all_products = json_decode($json_data_products, true);
        if ($all_products) {
            foreach ($all_products as $p) {
                if (($p['id'] ?? '') === $product_id) {
                    $product_exists = true;
                    break;
                }
            }
        }
    }
    
    if (!$product_exists) {
        http_response_code(404);
        die('خطأ: معرف المنتج (ID) غير موجود في قاعدة بيانات المنتجات (products.json). يرجى التأكد من الـ ID.');
    }

    // 2. تجهيز العرض الجديد
    $new_offer = [
        'id' => generateUniqueId(),
        'offer_title' => $offer_title,
        'product_id' => $product_id,
        'discount_percent' => $discount_percent,
        'end_date' => $end_date, // التاريخ بصيغة YYYY-MM-DD
        'offer_image' => $offer_image,
        'date_created' => date('Y-m-d H:i:s')
    ];

    // 3. قراءة العروض الحالية
    $offers = [];
    if (file_exists($offers_file) && filesize($offers_file) > 0) {
        $json_data = file_get_contents($offers_file);
        $offers = json_decode($json_data, true);
        if ($offers === null) {
            $offers = [];
        }
    }

    // 4. إضافة العرض الجديد وحفظ الملف
    $offers[] = $new_offer;

    if (file_put_contents($offers_file, json_encode($offers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
        echo 'تم حفظ العرض بنجاح. معرف العرض: ' . $new_offer['id'];
    } else {
        http_response_code(500);
        echo 'خطأ: لم يتمكن النظام من كتابة البيانات إلى ملف offers.json.';
    }

} else {
    http_response_code(405);
    echo 'خطأ: طريقة الطلب غير مدعومة.';
}
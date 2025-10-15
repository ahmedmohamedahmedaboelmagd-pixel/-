<?php
// إيقاف عرض جميع الأخطاء والتحذيرات (يفضل إخفاؤها في بيئة الإنتاج)
error_reporting(0);
ini_set('display_errors', 0);

// مسارات الملفات (تأكد من أن هذه الملفات في نفس المجلد)
$products_file = 'products.json'; 
$orders_file = 'orders.json';

// دالة لتوليد رقم طلب فريد
if (!function_exists('generateOrderId')) {
    function generateOrderId() {
        // توليد ID بناءً على التاريخ والوقت ورقم عشوائي
        return 'ORD-' . date('YmdHis') . rand(100, 999);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. جلب بيانات العميل المحدثة من النموذج
    $customer_name = trim($_POST['full_name'] ?? 'ضيف');
    $phone = trim($_POST['phone'] ?? 'غير محدد'); // حقل جديد
    $email = trim($_POST['email'] ?? 'غير محدد'); // حقل جديد
    $address = trim($_POST['address'] ?? 'غير محدد');
    $city = trim($_POST['city'] ?? 'غير محدد');
    $payment_method = trim($_POST['payment_method'] ?? 'cash_on_delivery');
    
    // جلب محتوى السلة من الحقل المخفي
    $cart_items_json = $_POST['cart_items_json'] ?? '[]';
    $cart_items = json_decode($cart_items_json, true);
    
    // التحقق من البيانات الأساسية
    if (empty($cart_items) || empty($customer_name) || empty($address) || empty($city)) {
        // يمكنك توجيه المستخدم لصفحة خطأ أو رسالة
        header("Location: checkout.php?error=data_missing");
        exit;
    }
    
    $order_id = generateOrderId();
    $total_amount = 0; 
    
    // 2. قراءة ملف المنتجات
    $all_products = [];
    if (file_exists($products_file) && filesize($products_file) > 0) {
        $json_data = file_get_contents($products_file);
        $all_products = json_decode($json_data, true);
        if ($all_products === null) $all_products = [];
    }
    $updated_products = $all_products;
    $order_products = [];

    // 3. تحديث المخزون وحساب الإجمالي النهائي
    foreach ($cart_items as $item) {
        // البحث عن المنتج باستخدام الـ ID
        $product_index = array_search($item['id'], array_column($updated_products, 'id'));
        
        if ($product_index !== false) {
            $product = $updated_products[$product_index];
            $ordered_quantity = intval($item['quantity']);
            
            if ($ordered_quantity > 0 && $ordered_quantity <= $product['quantity']) {
                // خصم الكمية من المخزون
                $updated_products[$product_index]['quantity'] -= $ordered_quantity;
                
                // حساب السعر الإجمالي للمنتج وإضافته للإجمالي العام
                $item_price = floatval($product['price']);
                $item_total = $item_price * $ordered_quantity;
                $total_amount += $item_total;
                
                // حفظ بيانات المنتج في الطلب (للتاريخ)
                $order_products[] = [
                    'id' => $item['id'],
                    'name' => $product['name'],
                    'price' => $item_price,
                    'quantity' => $ordered_quantity,
                    'total' => round($item_total, 2)
                ];
            }
        }
    }
    
    // 4. حفظ ملف المنتجات المحدث (خصم الكميات)
    file_put_contents($products_file, json_encode($updated_products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    
    // 5. تجهيز بيانات الطلب الجديد (كاملة)
    $new_order = [
        'order_id' => $order_id,
        'date' => date('Y-m-d H:i:s'),
        'customer_name' => $customer_name,
        'phone' => $phone, // **مُضاف**
        'email' => $email, // **مُضاف**
        'address' => $address,
        'city' => $city,
        'payment_method' => $payment_method,
        'total_amount' => round($total_amount, 2),
        'products' => $order_products,
        'status' => 'قيد المراجعة' // الحالة الافتراضية
    ];

    // 6. قراءة وحفظ ملف الطلبات (orders.json)
    $all_orders = [];
    if (file_exists($orders_file) && filesize($orders_file) > 0) {
        $json_data = file_get_contents($orders_file);
        $all_orders = json_decode($json_data, true);
        if ($all_orders === null) $all_orders = [];
    }
    
    $all_orders[] = $new_order;
    
    file_put_contents($orders_file, json_encode($all_orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    // 7. مسح السلة من متصفح العميل (Local Storage)
    echo "<script>localStorage.removeItem('shoppingCart');</script>";

    // 8. التوجيه إلى صفحة التأكيد (يجب إنشاء ملف order_confirmation.php)
    $confirmation_params = http_build_query([
        'order_id' => $order_id,
        'customer' => $customer_name,
        'method' => $payment_method,
        'total' => round($total_amount, 2)
    ]);

    // نستخدم Refresh لتنفيذ الكود قبل التوجيه
    header("Refresh: 0; URL=order_confirmation.php?" . $confirmation_params);
    exit;

} else {
    // توجيه المستخدم للصفحة الرئيسية في حال الدخول بطريقة خاطئة
    header("Location: index.html");
    exit;
}
?><?php
// save_offer.php
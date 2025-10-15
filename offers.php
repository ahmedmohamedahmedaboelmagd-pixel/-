<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

// تحديد مسارات الملفات
$offers_file = 'offers.json';
$products_file = 'products.json';

// تحميل جميع المنتجات لربطها بالعروض
$all_products = [];
if (file_exists($products_file) && filesize($products_file) > 0) {
    $json_data_products = file_get_contents($products_file);
    $all_products = json_decode($json_data_products, true) ?? [];
}

// إنشاء مصفوفة منتجات مفهرسة بالـ ID لسهولة البحث
$products_by_id = [];
foreach ($all_products as $p) {
    $products_by_id[$p['id'] ?? ''] = $p;
}

// تحميل وتصفية العروض
$active_offers = [];
if (file_exists($offers_file) && filesize($offers_file) > 0) {
    $json_data_offers = file_get_contents($offers_file);
    $all_offers = json_decode($json_data_offers, true) ?? [];

    $today = date('Y-m-d');

    foreach ($all_offers as $offer) {
        $end_date = $offer['end_date'] ?? '1970-01-01';
        $product_id = $offer['product_id'] ?? '';
        
        // 1. التحقق من انتهاء الصلاحية (العرض نشط إذا كان تاريخ الانتهاء >= اليوم)
        // 2. التحقق من وجود المنتج المرتبط
        if ($end_date >= $today && isset($products_by_id[$product_id])) {
            $product_details = $products_by_id[$product_id];
            
            // حساب السعر الجديد (بعد الخصم)
            $original_price = $product_details['price'] ?? 0;
            $discount_percent = $offer['discount_percent'] ?? 0;
            $discount_amount = ($original_price * $discount_percent) / 100;
            $new_price = $original_price - $discount_amount;

            // دمج تفاصيل المنتج مع تفاصيل العرض
            $offer['product_details'] = $product_details;
            $offer['original_price'] = number_format($original_price, 2);
            $offer['new_price'] = number_format($new_price, 2);
            
            $active_offers[] = $offer;
        }
    }
}

// دالة لعرض النجوم (للتناسق)
function renderStars($rating) {
    $stars_html = '';
    $full_stars = floor($rating);
    $has_half_star = ($rating - $full_stars) >= 0.5;
    $empty_stars = 5 - $full_stars - ($has_half_star ? 1 : 0);

    for ($i = 0; $i < $full_stars; $i++) {
        $stars_html .= '<i class="ri-star-fill"></i>';
    }
    if ($has_half_star) {
        $stars_html .= '<i class="ri-star-half-line"></i>';
    }
    for ($i = 0; $i < $empty_stars; $i++) {
        $stars_html .= '<i class="ri-star-line"></i>';
    }
    return $stars_html;
}

// دالة لتلخيص النص
function truncateText($text, $limit = 4) {
    $words = explode(' ', $text);
    if (count($words) > $limit) {
        return implode(' ', array_slice($words, 0, $limit)) . '...';
    }
    return $text;
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="style.css"> 
    <title>أفضل العروض والخصومات</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css"
    rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    
    <style>
        .product-content {
            /* تعديل grid-template-columns ليتناسب مع البطاقات الجديدة */
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }
        .box {
            position: relative;
        }
        .discount-tag {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: var(--main-color);
            color: var(--bg-color);
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: 700;
            z-index: 10;
        }
        .original-price {
            text-decoration: line-through;
            color: #94a3b8; /* رمادي فاتح */
            font-size: 0.9rem;
            margin-left: 10px;
        }
        .inbox .price {
            /* السعر الجديد باللون الأحمر */
            color: var(--main-color); 
            font-size: 1.3rem; 
        }
    </style>
</head>
<body>
    
    <header>
        <a href="index.html" class="logo"><img src="img/logo/2.png"></a>
        <ul class="nevbar">
            <li><a href="index.html">الرئيسية</a></li>
            <li><a href="new_arrivals.php">وصل حديثاً</a></li> 
            <li><a href="offers.php" class="active">العروض والخصومات</a></li> 
            <li><a href="#">المدونة</a></li>
        </ul>
        <div class="icons">
        <a href="#"><i class="ri-search-line"></i></a>
        <a href="#"><i class="ri-user-line"></i></a>
        <a href="#"><i class="ri-shopping-bag-3-line"></i></a>
        <a href="#"><i class="ri-heart-line"></i></a>
        <a href="#"><i class="ri-menu-line" id="menu-line"></i></a>
       </div>
    </header>
    
    <section class="product" style="padding-top: 100px;">
        <div class="middle-text">
            <h2>أفضل <span>العروض الحالية</span></h2>
            <p style="text-align: center; color: var(--other-color);">اغتنم الفرصة قبل انتهاء العروض المتاحة!</p>
        </div> 
        <div class="product-content">
            
            <?php 
            if (!empty($active_offers)) {
                foreach ($active_offers as $offer) {
                    
                    $product = $offer['product_details'];

                    // بيانات العرض
                    $offer_id = $offer['id'] ?? '';
                    $product_id = $product['id'] ?? '';
                    $product_name = htmlspecialchars($product['name'] ?? 'منتج غير معروف');
                    $product_desc_full = $product['description'] ?? 'لا يوجد وصف';
                    $product_desc_short = truncateText($product_desc_full, 4); 
                    
                    $product_image = $product['image'] ?? 'images/default.jpg';
                    if (strpos($product_image, '../') === 0) {
                        $product_image = substr($product_image, 3);
                    }
                    $product_image = htmlspecialchars($product_image);

                    // تعريف بيانات المنتج بصيغة JSON لاستخدامها في الـ wishlist
                    $product_data_attr = htmlspecialchars(json_encode($product));

                    // طباعة بطاقة المنتج (Product Card)
                    echo '<div class="box">';
                    
                    // شارة الخصم
                    echo '    <span class="discount-tag">-' . $offer['discount_percent'] . '%</span>';
                    
                    echo '    <div class="box-img">';
                    echo '        <img src="' . $product_image . '" alt="' . $product_name . '">';
                    echo '        <div class="icons2">';
                     echo '            <a 
                                        href="javascript:void(0)" 
                                        class="ri-heart-line wishlist-toggle" 
                                        data-product=\'' . $product_data_attr . '\'
                                        onclick="window.toggleWishlist(JSON.parse(this.getAttribute(\'data-product\')), this)"
                                      ></a>'; 
                    echo '            <a href="#" class="ri-shopping-bag-3-line"></a>';
                    echo '            <a href="details.php?id=' . $product_id . '" class="ri-eye-line"></a>'; 
                    echo '        </div>';
                    echo '    </div>';
                    echo '    <h3>' . $product_name . '</h3>';
                    echo '    <h4>' . htmlspecialchars($product_desc_short) . '</h4>';
                    echo '    <div class="inbox">';
                    // السعر الجديد والسعر الأصلي المشطوب
                    echo '        <a href="#" class="price">$' . $offer['new_price'] . ' <span class="original-price">$' . $offer['original_price'] . '</span></a>';
                    echo '        <div class="rating">' . renderStars($product['rating'] ?? 4.0) . '</div>';
                    echo '    </div>';
                    echo '</div>';
                }
            } else {
                echo '<p style="width: 100%; text-align: center; font-size: 1.2rem; color: #64748b; padding: 50px 0;">لا توجد عروض نشطة حالياً.</p>';
            }
            ?>
            
        </div> 
    </section>

    <section class="contact">
        </section>

    <script src="https://unpkg.com/scrollreveal@4.0.9/dist/scrollreveal.min.js"></script>
    <script src="script.js"></script>
    
</body>
</html>
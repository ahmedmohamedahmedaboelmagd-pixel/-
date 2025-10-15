<?php
// إيقاف عرض جميع الأخطاء والتحذيرات (لإخفاء رسائل التحذير مثل Undefined variable)
error_reporting(0);
ini_set('display_errors', 0);

// دالة لتلخيص النص إلى عدد محدد من الكلمات
if (!function_exists('truncateText')) {
    function truncateText($text, $limit = 4) {
        $words = explode(' ', $text);
        if (count($words) > $limit) {
            return implode(' ', array_slice($words, 0, $limit)) . '...';
        }
        return $text;
    }
}

// **تعديل: تحديد اسم الفئة الخاصة بهذه الصفحة (health_beauty)**
$current_category = 'health_beauty'; 
// تحديد مسار ملف JSON (يجب أن يكون في المجلد الرئيسي)
$json_file = '../products.json'; 

// قراءة المنتجات الديناميكية من ملف JSON
$all_products = [];
if (file_exists($json_file) && filesize($json_file) > 0) {
    $json_data = file_get_contents($json_file);
    $all_products = json_decode($json_data, true);
    if ($all_products === null) {
        $all_products = [];
    }
}

// تصفية المنتجات المضافة من الأدمن التي تنتمي لهذه الفئة
$dynamic_products = array_filter($all_products, function($product) use ($current_category) {
    return (isset($product['category']) && $product['category'] === $current_category);
});

// **تعديل: قائمة المنتجات الثابتة لقسم الصحة والجمال**
$static_products = [
    [
        'id' => 'static_hb001',
        'name' => 'مجموعة العناية بالبشرة',
        'description' => 'روتين كامل للعناية اليومية بالبشرة، يشمل غسول، تونر، ومرطب مغذٍ.',
        'price' => 75.00,
        'image' => '../images/health&beauty/skincare_kit.jpg',
        'rating' => 4.8
    ],
    [
        'id' => 'static_hb002',
        'name' => 'عطر نسائي فاخر',
        'description' => 'عطر برائحة الورد والياسمين يدوم طويلاً، مثالي للمناسبات المسائية.',
        'price' => 120.00,
        'image' => '../images/health&beauty/perfume.jpg',
        'rating' => 5.0
    ],
    [
        'id' => 'static_hb003',
        'name' => 'فرشاة مكياج احترافية',
        'description' => 'مجموعة فرش ناعمة وعالية الجودة لتطبيق المكياج بسلاسة واحترافية.',
        'price' => 45.00,
        'image' => '../images/health&beauty/makeup_brushes.jpg',
        'rating' => 4.2
    ],
    [
        'id' => 'static_hb004',
        'name' => 'مكمل غذائي فيتامين د',
        'description' => 'كبسولات بتركيز عالٍ لدعم صحة العظام وتقوية جهاز المناعة.',
        'price' => 25.50,
        'image' => '../images/health&beauty/vitamin_d.jpg',
        'rating' => 4.5
    ]
];

// دمج المنتجات الديناميكية والثابتة (الديناميكية تظهر أولاً)
$products_to_display = array_merge($dynamic_products, $static_products);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="../style.css"> 
    <title>قسم الصحة والجمال</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css"
    rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
</head>
<body>
    
    <header>
        <a href="../index.html" class="logo"><img src="../img/logo/2.png"></a>
        <ul class="nevbar">
            <li><a href="../index.html">الرئيسية</a></li>
            <li><a href="#">من نحن</a></li>
            <li><a href="#">خدماتنا</a></li>
            <li><a href="#">معرض الأعمال</a></li>
            <li><a href="#">تواصل معنا</a></li>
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
            <h2>منتجات قسم <span> الصحة والجمال </span></h2>
        </div> 
        <div class="product-content">
            
            <?php 
            if (!empty($products_to_display)) {
                foreach ($products_to_display as $product) {
                    
                    // بيانات المنتج
                    $product_id = $product['id'] ?? '';
                    $product_name = htmlspecialchars($product['name'] ?? 'منتج غير معروف');
                    $product_desc_full = $product['description'] ?? 'لا يوجد وصف';
                    
                    // استخدام الدالة لقص الوصف ليظهر مختصر
                    $product_desc_short = truncateText($product_desc_full, 4); 
                    
                    $product_price = number_format($product['price'] ?? 0, 2);
                    
                    // إضافة قيمة افتراضية للتقييم
                    $product_rating = $product['rating'] ?? 4.0; 
                    
                    // منطق معالجة مسار الصورة (للمنتجات التي أضيفت من الأدمن)
                    $product_image = $product['image'] ?? 'images/default.jpg';
                    if (strpos($product_image, 'http') === false && strpos($product_image, '..') === false && substr($product_image, 0, 1) !== '/') {
                        $product_image = '../' . $product_image;
                    }
                    $product_image = htmlspecialchars($product_image);
                    
                    
                    // ====== منطق عرض النجوم ======
                    $stars_html = '';
                    $full_stars = floor($product_rating);
                    $has_half_star = ($product_rating - $full_stars) >= 0.5;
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
                    // ==============================

                    // طباعة بطاقة المنتج (Product Card)
                    echo '<div class="box">';
                    echo '    <div class="box-img">';
                    echo '        <img src="' . $product_image . '" alt="' . $product_name . '">';
                    echo '        <div class="icons2">';
                    echo '            <a href="#" class="ri-heart-line"></a>';
                    echo '            <a href="#" class="ri-shopping-bag-3-line"></a>';
                    echo '            <a href="../details.php?id=' . $product_id . '" class="ri-eye-line"></a>'; 
                    echo '        </div>';
                    echo '    </div>';
                    echo '    <h3>' . $product_name . '</h3>';
                    echo '    <h4>' . htmlspecialchars($product_desc_short) . '</h4>';
                    echo '    <div class="inbox">';
                    echo '        <a href="#" class="price">$' . $product_price . '</a>';
                    echo '        <div class="rating">' . $stars_html . '</div>';
                    echo '    </div>';
                    echo '</div>';
                }
            } else {
                echo '<p style="width: 100%; text-align: center; font-size: 1.2rem; color: #64748b; padding: 50px 0;">لا توجد منتجات مضافة في هذه الفئة بعد.</p>';
            }
            ?>
            
        </div> 
    </section>

    <section class="contact">
        <div class="main-contact">
            
            <div class="contact-content">
                <h5>ابقى على تواصل</h5>
                <ul>
                    <li><a href="#">اترك ملاحظة</a></li>
                    <li><a href="#">الدليل</a></li>
                    <li><a href="#">المساعدة</a></li>
                    <li><a href="#">دارك مود</a></li>
                </ul>
            </div>

            <div class="contact-content">
                <h5>المصادر</h5>
                <ul>
                    <li><a href="#">الدعم</a></li>
                    <li><a href="#">افضل تصاميم</a></li>
                    <li><a href="#">المطوريين</a></li>
                    <li><a href="#">تعلم التصميم</a></li>
                </ul>
            </div>

            <div class="contact-content">
                <h5>اكتشف</h5>
                <ul>
                    <li><a href="#">الخصوصية </a></li>
                    <li><a href="#">تصميم الاعدادات</a></li>
                    <li><a href="#">الاسعار</a></li>
                    <li><a href="#">الشروط والأحكام </a></li>
                </ul>
            </div>

            <div class="contact-content">
                <h5>التواصل</h5>
                <ul>
                    <li><a href="#">القرارات </a></li>
                    <li><a href="#">البريد الإلكتروني</a></li>
                    <li><a href="#">الموقع</a></li>
                    <li><a href="#">وسائل التواصل </a></li>
                </ul>
            </div>
        </div>
        <div class="copy-right">
            <p>&copy; 2025 جميع الحقوق محفوظة. تصميم وتطوير <a href="#">اسم المتجر</a></p>
        </div>
    </section>

    <script src="https://unpkg.com/scrollreveal@4.0.9/dist/scrollreveal.min.js"></script>
    <script src="../script.js"></script>
    
</body>
</html><?php
// save_product.php
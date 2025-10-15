<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

// دالة لتلخيص النص إلى عدد محدد من الكلمات (للتناسق مع صفحات الأقسام)
if (!function_exists('truncateText')) {
    function truncateText($text, $limit = 4) {
        $words = explode(' ', $text);
        if (count($words) > $limit) {
            return implode(' ', array_slice($words, 0, $limit)) . '...';
        }
        return $text;
    }
}

// دالة لعرض النجوم (للتناسق مع صفحات الأقسام)
if (!function_exists('renderStars')) {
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
}

// دالة مساعدة لمعالجة مسار الصورة في PHP (لتتوافق مع المسار من المجلد الرئيسي)
if (!function_exists('fixImagePath')) {
    function fixImagePath($path) {
        // إذا كان المسار يبدأ بـ ../ (من داخل مجلد category)
        if (strpos($path, '../') === 0) {
            // قم بإزالة ../ ليعمل المسار من المجلد الرئيسي
            return substr($path, 3);
        }
        return $path;
    }
}


// تحديد مسار ملف JSON (بما أن هذه الصفحة في المجلد الرئيسي)
$json_file = 'products.json'; 

// قراءة المنتجات الديناميكية من ملف JSON
$all_products = [];
if (file_exists($json_file) && filesize($json_file) > 0) {
    $json_data = file_get_contents($json_file);
    $all_products = json_decode($json_data, true);
    if ($all_products === null) {
        $all_products = [];
    }
}

// منطق تصفية الأكثر طلباً (افتراضياً: ترتيب تنازلي حسب الكمية المباعة أو المشاهدات، هنا سنستخدم الكمية المتوفرة كمعيار عشوائي مؤقت)
// سنفترض هنا أن المنتجات الأكثر طلباً هي المنتجات التي لديها 'quantity' عالية (افتراضياً).
// *يجب عليك تعديل هذا المنطق لاحقاً ليعكس الطلب الفعلي*
$dynamic_products_sorted = $all_products; // ابدأ بجميع المنتجات

// هنا يجب أن يكون لديك منطق فرز حقيقي
// كمثال: فرز تنازلي حسب الكمية (نفترض أن الكمية العالية تعني منتجاً هاماً/شائعاً)
usort($dynamic_products_sorted, function($a, $b) {
    // استخدم تقييم المنتج كمعيار للأكثر طلباً
    $rating_a = $a['rating'] ?? 4.0;
    $rating_b = $b['rating'] ?? 4.0;
    
    // الأولوية للمنتجات ذات التقييم الأعلى
    if ($rating_a !== $rating_b) {
        return ($rating_a < $rating_b) ? 1 : -1;
    }
    
    // إذا تساوى التقييم، استخدم الكمية
    $quantity_a = $a['quantity'] ?? 0;
    $quantity_b = $b['quantity'] ?? 0;
    return ($quantity_a < $quantity_b) ? 1 : -1; 
});


// اقتصار على عدد معين من المنتجات (مثلاً 10)
$dynamic_products_sorted = array_slice($dynamic_products_sorted, 0, 10);

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأكثر طلباً - اسم المتجر</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css"
    rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
</head>
<body>

    <header>
        <a href="index.html" class="logo"><img src="img/logo/2.png"></a>

        <ul class="nevbar">
            <li><a href="index.html">الرئيسية</a></li>
            <li><a href="new_arrivals.php">وصل حديثاً</a></li>
            <li><a href="#">العروض والخصومات</a></li>
            <li><a href="#" class="active">الأكثر طلباً</a></li>
            <li><a href="#">من نحن</a></li>
            <li><a href="#">خدماتنا</a></li>
            <li><a href="#">معرض الأعمال</a></li>
            <li><a href="#">تواصل معنا</a></li>
            <li><a href="#">المدونة</a></li>
        </ul>
        <div class="icons">
            <a href="#"><i class="ri-search-line"></i></a>
            <a href="#"><i class="ri-user-line"></i></a>
            <a href="cart.html"><i class="ri-shopping-bag-3-line"></i></a>
            <a href="wishlist.html"><i class="ri-heart-line"></i></a>
            <a href="#"><i class="ri-menu-line" id="menu-line"></i></a>
        </div>
    </header>

    <section class="new-arrivals" id="new-arrivals">
        <div class="middle-text">
            <h2>المنتجات <span>الأكثر طلباً</span></h2>
        </div>

        <div class="product-content">
            <?php
            // عرض المنتجات الديناميكية التي تم تصفيتها (إن وجدت)
            if (!empty($dynamic_products_sorted)) {
                foreach ($dynamic_products_sorted as $product) {
                    // للتأكد من وجود جميع البيانات
                    $product_id = $product['id'] ?? '';
                    $product_name = $product['name'] ?? 'منتج غير معروف';
                    $product_price = $product['price'] ?? 0.00;
                    $product_image = $product['image'] ?? 'images/default.jpg';
                    $product_description = truncateText($product['description'] ?? '');
                    $product_rating = $product['rating'] ?? 4.0;
                    
                    // NEW: تجهيز بيانات المنتج لـ JavaScript
                    $product_data = [
                        'id' => $product_id,
                        'name' => $product_name,
                        'price' => $product_price,
                        'image' => $product_image 
                    ];
                    $product_data_attr = htmlspecialchars(json_encode($product_data), ENT_QUOTES, 'UTF-8');
                    // END NEW

                    echo '<div class="box">';
                    echo '    <div class="box-img">';
                    echo '        <img src="' . fixImagePath($product_image) . '" alt="' . $product_name . '">';
                    echo '        <div class="icons2">';
                    // MODIFIED: ربط زر القلب بدالة toggleWishlist وتمرير بيانات المنتج
                    echo '            <a 
                                        href="javascript:void(0)" 
                                        class="ri-heart-line wishlist-toggle" 
                                        data-product=\'' . $product_data_attr . '\'
                                        onclick="window.toggleWishlist(JSON.parse(this.getAttribute(\'data-product\')), this)"
                                      ></a>'; 
                    echo '            <a href="cart.html" class="ri-shopping-bag-3-line"></a>';
                    echo '            <a href="details.php?id=' . $product_id . '" class="ri-eye-line"></a>';
                    echo '        </div>';
                    echo '    </div>';
                    echo '    <h3>' . $product_name . '</h3>';
                    echo '    <h4>' . $product_description . '</h4>';
                    echo '    <div class="inbox">';
                    echo '        <a href="#" class="price">$' . number_format($product_price, 2) . '</a>';
                    echo '        <div class="rating">' . renderStars($product_rating) . '</div>';
                    echo '    </div>';
                    echo '</div>';
                }
            } else {
                echo '<p style="text-align: center; grid-column: 1 / -1;">لا توجد منتجات مصنفة كالأكثر طلباً حالياً.</p>';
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
    <script src="script.js"></script>
    <script src="wishlist.js"></script>
    
</body>
</html>
<?php
// save_product.php
?>
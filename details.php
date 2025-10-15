<?php
// إيقاف عرض جميع الأخطاء والتحذيرات (لبيئة الإنتاج)
error_reporting(0);
ini_set('display_errors', 0);

// دالة لعرض النجوم (للتناسق مع الصفحات الأخرى)
if (!function_exists('renderStars')) {
    function renderStars($rating) {
        $stars_html = '';
        $full_stars = floor($rating);
        $has_half_star = ($rating - $full_stars) >= 0.5;
        $empty_stars = 5 - $full_stars - ($has_half_star ? 1 : 0);

        // لون النجوم من CSS: var(--accent-color)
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
function fixImagePath($path) {
    if (empty($path)) return 'images/default.jpg';
    // إذا كان المسار يبدأ بـ '../' مثل '../images/product.jpg'
    if (strpos($path, '../') === 0) {
        return substr($path, 3); // يحذف أول ثلاثة أحرف (../)
    }
    return $path;
}

// 1. جلب معرف المنتج من الـ URL
$product_id = $_GET['id'] ?? null;

// 2. تحديد مسار ملف JSON
$json_file = 'products.json'; 

// 3. قراءة المنتجات من ملف JSON
$all_products = [];
if (file_exists($json_file) && filesize($json_file) > 0) {
    $json_data = file_get_contents($json_file);
    $all_products = json_decode($json_data, true);
    if ($all_products === null) {
        $all_products = [];
    }
}

// 4. البحث عن المنتج
$product = null;
$product_found = false;
if ($product_id) {
    foreach ($all_products as $p) {
        if ($p['id'] === $product_id) {
            $product = $p;
            $product_found = true;
            break;
        }
    }
}

if (!$product_found) {
    $page_title = 'خطأ: المنتج غير موجود';
    // في حالة عدم العثور على المنتج، سيتم عرض رسالة الخطأ داخل الصفحة
} else {
    $page_title = htmlspecialchars($product['name'] ?? 'تفاصيل المنتج');
    
    // تجهيز بيانات المنتج للـ JavaScript لزر الإضافة للعربة
    $product_for_js = [
        'id'    => $product['id'],
        'name'  => $product['name'] ?? '',
        'price' => $product['price'] ?? 0,
        'image' => fixImagePath($product['image'] ?? 'images/default.jpg')
    ];
    $product_json_string = json_encode($product_for_js);
    
    // جلب مسارات الصور الإضافية ورابط الفيديو
    $main_image = fixImagePath($product['image'] ?? 'images/default.jpg');
    // تنقية وتصحيح مسارات الصور الثانوية
    $secondary_images = array_map('fixImagePath', array_filter($product['secondary_images'] ?? []));
    $video_url = $product['video_url'] ?? null;

    $product_data = [
    'id' => $product_details['id'],
    'name' => $product_details['name'],
    'price' => $product_details['price'],
    'image' => $product_details['image']
];
$product_data_attr = htmlspecialchars(json_encode($product_data), ENT_QUOTES, 'UTF-8');
// END NEW
}
?>


<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
     <link rel="stylesheet" href="style.css"> 
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    
    <style>
        /* تنسيقات خاصة لصفحة تفاصيل المنتج */
        .product-details-section {
            padding: 100px 5% 50px;
            display: flex;
            gap: 40px;
            direction: rtl;
        }
        .product-gallery {
            flex: 1;
            max-width: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .main-media-container {
            width: 100%;
            height: 500px;
            background-color: #f8fafc;
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        .main-media-container img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
        }
        .main-media-container iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: none; /* إخفاء الإطار في البداية */
        }
        .thumbnails-strip {
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        .thumbnail-box {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: border-color 0.3s;
            background-color: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .thumbnail-box:hover, .thumbnail-box.active {
            border-color: var(--main-color);
        }
        .thumbnail-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .thumbnail-box .ri-video-line {
            font-size: 2rem;
            color: var(--other-color);
        }
        
        .product-info {
            flex: 1;
            max-width: 50%;
            padding-right: 20px;
        }
        .product-info h1 {
            font-size: 2.8rem;
            color: var(--text-color);
            margin-bottom: 10px;
        }
        .product-info .rating {
            color: var(--accent-color);
            margin-bottom: 15px;
            font-size: 1.2rem;
        }
        .product-info .price {
            font-size: 2.5rem;
            color: var(--main-color);
            font-weight: 700;
            display: block;
            margin-bottom: 25px;
        }
        .product-info p {
            font-size: 1.1rem;
            color: var(--other-color);
            line-height: 1.8;
            margin-bottom: 30px;
        }
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }
        .quantity-selector label {
            font-weight: 600;
            color: var(--text-color);
            font-size: 1.1rem;
        }
        .quantity-selector input {
            width: 80px;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            text-align: center;
            font-size: 1rem;
        }
        .main-btn {
            background-color: var(--main-color);
            color: var(--bg-color);
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .main-btn:hover {
            background-color: #c93030;
        }
        .availability {
            margin-top: 20px;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .available { color: #10b981; } /* أخضر */
        .unavailable { color: var(--main-color); } /* أحمر */
    </style>
</head>
<body>
    
    <header>
        <a href="index.html" class="logo"><img src="img/logo/2.png"></a>
        <ul class="nevbar">
            <li><a href="index.html">الرئيسية</a></li>
            <li><a href="new_arrivals.php">وصل حديثاً</a></li> 
            <li><a href="offers.php">العروض والخصومات</a></li> 
            <li><a href="most_requested.php">الأكثر طلباً</a></li> 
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
        <a href="#"><i class="ri-heart-line"></i></a>
        <a href="#"><i class="ri-menu-line" id="menu-line"></i></a>
       </div>
    </header>

    <section class="product-details-section">
        
        <?php if (!$product_found): ?>
            <div style="width: 100%; text-align: center; padding: 100px 0;">
                <h1 style="color: var(--main-color);">عذراً، المنتج المطلوب غير موجود.</h1>
                <p style="font-size: 1.2rem; margin-top: 20px;">يمكنك العودة إلى <a href="index.html" style="color: var(--other-color); text-decoration: underline;">الصفحة الرئيسية</a>.</p>
            </div>
        <?php else: 
            // بيانات المنتج موجودة، ابدأ العرض
            $rating = $product['rating'] ?? 4.5;
            $price = number_format($product['price'] ?? 0, 2);
            $description = htmlspecialchars($product['description'] ?? 'لا يوجد وصف مفصل لهذا المنتج.');
            $quantity_in_stock = $product['quantity'] ?? 0;
            $availability_class = $quantity_in_stock > 0 ? 'available' : 'unavailable';
            $availability_text = $quantity_in_stock > 0 ? 'متوفر حالياً' : 'نفذت الكمية';
        ?>

        <div class="product-gallery">
            <div class="main-media-container">
                <img id="mainProductImage" src="<?php echo $main_image; ?>" alt="<?php echo $page_title; ?>" style="display: block;">
                <iframe 
                    id="productVideoFrame" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen
                    style="display: none;"
                ></iframe>
            </div>

            <div class="thumbnails-strip">
                
                <div class="thumbnail-box active" data-type="image" data-url="<?php echo $main_image; ?>">
                    <img src="<?php echo $main_image; ?>" alt="صورة المنتج الرئيسية">
                </div>
                
                <?php 
                // الصور الثانوية
                foreach ($secondary_images as $index => $sec_image_path) {
                    if (!empty($sec_image_path) && $sec_image_path !== 'images/default.jpg') {
                        echo '<div class="thumbnail-box" data-type="image" data-url="' . htmlspecialchars($sec_image_path) . '">';
                        echo '    <img src="' . htmlspecialchars($sec_image_path) . '" alt="صورة ثانوية ' . ($index + 1) . '">';
                        echo '</div>';
                    }
                }
                
                // رابط الفيديو
                if (!empty($video_url)) {
                    echo '<div class="thumbnail-box" data-type="video" data-url="' . htmlspecialchars($video_url) . '">';
                    echo '    <i class="ri-video-line"></i>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>

        <div class="product-info">
            <h1><?php echo $page_title; ?></h1>
            <div class="rating"><?php echo renderStars($rating); ?></div>
            <span class="price">$<?php echo $price; ?></span>
            
            <p><?php echo nl2br($description); ?></p>
            
            <div class="availability">
                الحالة: <span class="<?php echo $availability_class; ?>"><?php echo $availability_text; ?></span>
            </div>

            <div class="quantity-selector">
                <label for="quantityInput">الكمية:</label>
                <input type="number" id="quantityInput" value="1" min="1" max="<?php echo $quantity_in_stock; ?>" <?php echo ($quantity_in_stock <= 0) ? 'disabled' : ''; ?>>
            </div>
            
            <button 
                class="main-btn" 
                id="addToCartBtn"
                onclick='
                    // التحقق من أن حقل الكمية متاح وغير معطّل قبل القراءة
                    const qtyInput = document.getElementById("quantityInput");
                    const qty = parseInt(qtyInput.value);
                    
                    // استدعاء دالة addToCart من cart.js
                    if (qty > 0 && !qtyInput.disabled) {
                         window.addToCart(<?php echo $product_json_string; ?>, qty);
                    } else if (qtyInput.disabled) {
                        alert("لا يمكن إضافة المنتج، نفذت الكمية.");
                    } else {
                        alert("الكمية يجب أن تكون أكبر من صفر.");
                    }
                '
                <?php echo ($quantity_in_stock <= 0) ? 'disabled' : ''; ?>
            >
                <i class="ri-shopping-bag-3-line"></i> إضافة إلى العربة 
            </button>
        </div>
        
        <?php endif; ?>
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
    <script src="cart.js"></script> 

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mainImage = document.getElementById('mainProductImage');
            const videoFrame = document.getElementById('productVideoFrame');
            const thumbnails = document.querySelectorAll('.thumbnail-box');

            if (mainImage && thumbnails.length > 0) {
                thumbnails.forEach(thumbnail => {
                    thumbnail.addEventListener('click', function() {
                        const mediaType = this.getAttribute('data-type');
                        const mediaUrl = this.getAttribute('data-url');

                        // 1. إزالة حالة النشط من كل الصور المصغرة وإضافتها للمنقر عليها
                        thumbnails.forEach(t => t.classList.remove('active'));
                        this.classList.add('active');

                        // 2. إخفاء الكل
                        mainImage.style.display = 'none';
                        if (videoFrame) {
                            videoFrame.style.display = 'none';
                            // إيقاف الفيديو عند التبديل لمنع التشغيل في الخلفية
                            videoFrame.src = ""; 
                        }

                        // 3. عرض الوسيط المطلوب
                        if (mediaType === 'image') {
                            // عرض الصورة
                            mainImage.src = mediaUrl;
                            mainImage.style.display = 'block';
                        } else if (mediaType === 'video') {
                            if (videoFrame) {
                                // عرض الفيديو وبدء التشغيل (عبر تعيين المصدر)
                                // إضافة بارامترات تشغيل تلقائي وإخفاء العناصر المتعلقة باليوتيوب
                                videoFrame.src = mediaUrl + '?autoplay=1&rel=0&modestbranding=1'; 
                                videoFrame.style.display = 'block';
                            }
                             // NEW: استدعاء تحديث الأيقونة عند تحميل الصفحة
        // يتم استدعاؤها في wishlist.js ولكن قد تحتاج إلى استدعاء يدوي لزر صفحة التفاصيل
        document.addEventListener('DOMContentLoaded', function() {
            // تحديث الأيقونة الرئيسية لصفحة التفاصيل
            const detailWishlistBtn = document.querySelector('.wishlist-details-btn');
            if (detailWishlistBtn && window.isInWishlist) {
                const productData = JSON.parse(detailWishlistBtn.getAttribute('data-product'));
                if (window.isInWishlist(productData.id)) {
                    detailWishlistBtn.classList.remove('ri-heart-line');
                    detailWishlistBtn.classList.add('ri-heart-fill');
                }
                        }
                    });
                });
            }
        });
         const wishlistKey = 'productWishlist';
            const wishlistBtn = document.getElementById('wishlist-btn');

            // نتأكد من أن زر القلب موجود في الصفحة قبل المتابعة
            if (wishlistBtn) {
                const productId = wishlistBtn.getAttribute('data-product-id');

                // 1. وظيفة لجلب قائمة الرغبات من التخزين المحلي
                function getWishlist() {
                    try {
                        // يتم تخزين قائمة الرغبات كمصفوفة من معرّفات المنتجات
                        return JSON.parse(localStorage.getItem(wishlistKey) || '[]');
                    } catch (e) {
                        console.error("Error reading localStorage:", e);
                        return [];
                    }
                }

                // 2. وظيفة لتحديث زر القلب عند تحميل الصفحة
                function updateWishlistButton() {
                    const wishlist = getWishlist();
                    const icon = wishlistBtn.querySelector('i');
                    
                    if (wishlist.includes(productId)) {
                        // المنتج موجود في قائمة الرغبات
                        wishlistBtn.classList.add('active');
                        icon.classList.remove('ri-heart-line');
                        icon.classList.add('ri-heart-fill');
                    } else {
                        // المنتج غير موجود
                        wishlistBtn.classList.remove('active');
                        icon.classList.remove('ri-heart-fill');
                        icon.classList.add('ri-heart-line');
                    }
                }

                // 3. معالج حدث النقر لزر القلب
                wishlistBtn.addEventListener('click', function() {
                    let wishlist = getWishlist();
                    const icon = this.querySelector('i');

                    if (wishlist.includes(productId)) {
                        // المنتج موجود، قم بإزالته
                        wishlist = wishlist.filter(id => id !== productId);
                        localStorage.setItem(wishlistKey, JSON.stringify(wishlist));
                        
                        // تحديث المظهر
                        this.classList.remove('active');
                        icon.classList.remove('ri-heart-fill');
                        icon.classList.add('ri-heart-line');
                        alert('✅ تمّت إزالة المنتج من قائمة الرغبات!');
                    } else {
                        // المنتج غير موجود، قم بإضافته
                        wishlist.push(productId);
                        localStorage.setItem(wishlistKey, JSON.stringify(wishlist));
                        
                        // تحديث المظهر
                        this.classList.add('active');
                        icon.classList.remove('ri-heart-line');
                        icon.classList.add('ri-heart-fill');
                        alert('⭐ تمّت إضافة المنتج إلى قائمة الرغبات!');
                    }
                });

                // تحديث حالة الزر عند تحميل الصفحة
                updateWishlistButton();
            }

    </script>
</body>
</html>

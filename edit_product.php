<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

// مسار ملف JSON
$json_file = 'products.json'; 

$product_id = $_GET['id'] ?? '';
$product_data = null;

// قراءة المنتجات
$all_products = [];
if (file_exists($json_file) && filesize($json_file) > 0) {
    $json_data = file_get_contents($json_file);
    $all_products = json_decode($json_data, true);
    if ($all_products === null) {
        $all_products = [];
    }
}

// البحث عن المنتج المطلوب
foreach ($all_products as $product) {
    if (isset($product['id']) && $product['id'] === $product_id) {
        $product_data = $product;
        break;
    }
}

// إذا لم يتم العثور على المنتج، وجه المستخدم إلى لوحة الإدارة
if (!$product_data) {
    header("Location: admin.php?status=error&message=Product not found");
    exit;
}

// استخراج الصور الثانوية ورابط الفيديو بشكل آمن
$secondary_image_1 = $product_data['secondary_images'][0] ?? '';
$secondary_image_2 = $product_data['secondary_images'][1] ?? '';
$video_url = $product_data['video_url'] ?? '';

?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المنتج: <?php echo htmlspecialchars($product_data['name'] ?? ''); ?></title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    
    <style>
        /* إعادة استخدام تنسيقات لوحة الأدمن */
        body { background-color: #f1f5f9; direction: rtl; }
        .admin-container {
            max-width: 700px;
            margin: 50px auto;
            padding: 30px;
            background: var(--bg-color);
            border-radius: 15px;
            box-shadow: var(--shadow-light);
        }
        .admin-container h1 {
            text-align: center;
            color: var(--text-color);
            margin-bottom: 30px;
            font-size: var(--h2-font);
        }
        /* (أضف تنسيقات حقول الفورم والزر من admin.php هنا...) */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--other-color); }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 12px 15px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; font-size: 1rem;
        }
        .form-group-inline { display: flex; gap: 20px; }
        .form-group-inline > .form-group { flex: 1; }
        .submit-btn { display: block; width: 100%; padding: 15px; margin-top: 30px; background-color: var(--main-color); color: var(--bg-color); border: none; border-radius: 8px; font-size: 1.2rem; font-weight: 700; cursor: pointer; transition: background-color 0.3s ease; }
        .submit-btn:hover { background-color: #d93030; }
        
        .message { padding: 15px; border-radius: 8px; margin-top: 20px; text-align: center; font-weight: 500; display: none; }
        .message.success { background-color: #e8f5e9; color: #388e3c; border: 1px solid #388e3c; }
        .message.error { background-color: #fce4e4; color: #d32f2f; border: 1px solid #d32f2f; }

    </style>
</head>
<body>
    <div class="admin-container">
        <h1>تعديل المنتج: <?php echo htmlspecialchars($product_data['name'] ?? ''); ?></h1>
        
        <form action="process_edit.php" method="POST" id="editProductForm">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($product_data['id'] ?? ''); ?>">

            <div class="form-group">
                <label for="name">اسم المنتج:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product_data['name'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="category">التصنيف:</label>
                <select id="category" name="category" required>
                    <?php 
                        $categories = [
                            'electronics' => 'إلكترونيات', 
                            'clothing' => 'ملابس', 
                            'home_appliances' => 'أجهزة منزلية', 
                            'health_beauty' => 'صحة وجمال'
                        ];
                        $current_category = $product_data['category'] ?? '';

                        foreach ($categories as $value => $label) {
                            $selected = ($current_category === $value) ? 'selected' : '';
                            echo "<option value=\"{$value}\" {$selected}>{$label}</option>";
                        }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="description">وصف المنتج:</label>
                <textarea id="description" name="description" rows="5" required><?php echo htmlspecialchars($product_data['description'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group-inline">
                <div class="form-group">
                    <label for="price">السعر (بالدولار):</label>
                    <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?php echo htmlspecialchars($product_data['price'] ?? 0); ?>" required>
                </div>
                <div class="form-group">
                    <label for="quantity">الكمية المتوفرة:</label>
                    <input type="number" id="quantity" name="quantity" min="0" value="<?php echo (int)($product_data['quantity'] ?? 0); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="image">مسار الصورة الرئيسية (URL/Path):</label>
                <input type="text" id="image" name="image" value="<?php echo htmlspecialchars($product_data['image'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group-inline">
                <div class="form-group">
                    <label for="secondary_image_1">مسار الصورة الثانوية 1:</label>
                    <input type="text" id="secondary_image_1" name="secondary_image_1" value="<?php echo htmlspecialchars($secondary_image_1); ?>">
                </div>
                <div class="form-group">
                    <label for="secondary_image_2">مسار الصورة الثانوية 2:</label>
                    <input type="text" id="secondary_image_2" name="secondary_image_2" value="<?php echo htmlspecialchars($secondary_image_2); ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="video_url">رابط فيديو (YouTube Embed URL):</label>
                <input type="url" id="video_url" name="video_url" value="<?php echo htmlspecialchars($video_url); ?>" placeholder="مثال: https://www.youtube.com/embed/XXXXXX">
            </div>

            <button type="submit" class="submit-btn">حفظ التعديلات</button>
        </form>
        
        <div id="message" class="message"></div>
    </div>

    <script>
        // يمكن استخدام Fetch API هنا لعرض رسالة التحديث دون مغادرة الصفحة
        document.getElementById('editProductForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = e.target;
            const messageDiv = document.getElementById('message');
            
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form)
            })
            .then(response => response.text())
            .then(data => {
                messageDiv.textContent = data;
                
                if (data.includes('تم تحديث المنتج بنجاح')) {
                    messageDiv.className = 'message success';
                    // توجيه المستخدم لصفحة الأدمن مع رسالة نجاح
                    setTimeout(() => {
                        window.location.href = 'admin.php?status=updated';
                    }, 1000); 
                } else {
                    messageDiv.className = 'message error';
                }
                messageDiv.style.display = 'block';
            })
            .catch(error => {
                messageDiv.textContent = 'حدث خطأ في الشبكة: ' + error.message;
                messageDiv.className = 'message error';
                messageDiv.style.display = 'block';
            });
        });
    </script>
</body>
</html>
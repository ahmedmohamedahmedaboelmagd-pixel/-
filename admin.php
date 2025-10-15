<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

// مسار ملف JSON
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

// عرض رسالة النجاح أو الخطأ
$message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'added') {
        $message = '<div class="message success">✅ تم حفظ المنتج بنجاح!</div>';
    } elseif ($_GET['status'] === 'deleted') {
        $message = '<div class="message success">✅ تم حذف المنتج بنجاح!</div>';
    } elseif ($_GET['status'] === 'updated') {
        $message = '<div class="message success">✅ تم تحديث المنتج بنجاح!</div>';
    } elseif ($_GET['status'] === 'error') {
        $message = '<div class="message error">❌ حدث خطأ في العملية.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الإدارة - المتجر</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #f1f5f9; direction: rtl; }
        
        .admin-nav {
            background-color: var(--main-color);
            padding: 15px 0;
            margin-bottom: 30px;
            box-shadow: var(--shadow-light);
            text-align: center;
        }
        .admin-nav button {
            background: none;
            border: none;
            color: white;
            padding: 10px 20px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background-color 0.3s;
            border-radius: 5px;
            margin: 0 5px;
        }
        .admin-nav button.active,
        .admin-nav button:hover {
            background-color: #d93030; /* لون أغمق قليلاً */
        }
        
        .tab-content { display: none; padding-top: 20px; }
        .tab-content.active { display: block; }

        .admin-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 30px;
            background: var(--bg-color);
            border-radius: 15px;
            box-shadow: var(--shadow-light);
        }

        /* تنسيقات جدول إدارة المنتجات */
        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .product-table th, .product-table td {
            border: 1px solid #ccc;
            padding: 12px 8px;
            text-align: center;
            font-size: 0.95rem;
        }
        .product-table th {
            background-color: #e2e8f0;
            font-weight: 700;
        }
        .product-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .product-table img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }
        .action-btns a, .action-btns button {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            margin: 0 3px;
            transition: background-color 0.3s;
        }
        .action-btns .edit-btn {
            background-color: var(--other-color);
            color: white;
        }
        .action-btns .edit-btn:hover {
            background-color: #1e293b;
        }
        .action-btns .delete-btn {
            background-color: var(--main-color);
            color: white;
        }
        .action-btns .delete-btn:hover {
            background-color: #d93030;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <h1>لوحة تحكم المتجر</h1>
        
        <div class="admin-nav">
            <button class="tab-btn active" data-tab="add-product">إضافة منتج جديد</button>
            <button class="tab-btn" data-tab="manage-products">إدارة المنتجات</button>
        </div>

        <?php echo $message; ?>

        <div id="add-product" class="tab-content active">
            <form action="save_product.php" method="POST" id="productForm">
                <div class="form-group">
                    <label for="name">اسم المنتج:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="category">التصنيف:</label>
                    <select id="category" name="category" required>
                        <option value="">اختر تصنيف</option>
                        <option value="electronics">إلكترونيات</option>
                        <option value="clothing">ملابس</option>
                        <option value="home_appliances">أجهزة منزلية</option>
                        <option value="health_beauty">صحة وجمال</option>
                        </select>
                </div>
                
                <div class="form-group">
                    <label for="description">وصف المنتج:</label>
                    <textarea id="description" name="description" rows="5" required></textarea>
                </div>
                
                <div class="form-group-inline">
                    <div class="form-group">
                        <label for="price">السعر (بالدولار):</label>
                        <input type="number" id="price" name="price" step="0.01" min="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="quantity">الكمية المتوفرة:</label>
                        <input type="number" id="quantity" name="quantity" min="0" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="image">مسار الصورة الرئيسية (URL/Path):</label>
                    <input type="text" id="image" name="image" placeholder="مثال: images/electronics/product_name.jpg" required>
                </div>
                
                <div class="form-group-inline">
                    <div class="form-group">
                        <label for="secondary_image_1">مسار الصورة الثانوية 1:</label>
                        <input type="text" id="secondary_image_1" name="secondary_image_1">
                    </div>
                    <div class="form-group">
                        <label for="secondary_image_2">مسار الصورة الثانوية 2:</label>
                        <input type="text" id="secondary_image_2" name="secondary_image_2">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="video_url">رابط فيديو (YouTube Embed URL):</label>
                    <input type="url" id="video_url" name="video_url" placeholder="مثال: https://www.youtube.com/embed/XXXXXX">
                </div>

                <button type="submit" class="submit-btn">إضافة المنتج</button>
            </form>
            <div id="message" class="message"></div>
        </div>

        <div id="manage-products" class="tab-content">
            <h2>قائمة المنتجات الحالية (<?php echo count($all_products); ?>)</h2>
            
            <?php if (empty($all_products)): ?>
                <p style="text-align: center; color: var(--other-color);">لا توجد منتجات مضافة حالياً.</p>
            <?php else: ?>
                <table class="product-table">
                    <thead>
                        <tr>
                            <th>صورة</th>
                            <th>ID</th>
                            <th>اسم المنتج</th>
                            <th>التصنيف</th>
                            <th>السعر</th>
                            <th>الكمية</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_products as $product): ?>
                        <tr>
                            <td><img src="<?php echo htmlspecialchars($product['image'] ?? 'images/default.jpg'); ?>" alt="صورة المنتج"></td>
                            <td><?php echo htmlspecialchars($product['id'] ?? 'N/A'); ?></td>
                            <td style="text-align: right;"><?php echo htmlspecialchars($product['name'] ?? 'منتج غير معرف'); ?></td>
                            <td><?php echo htmlspecialchars($product['category'] ?? 'N/A'); ?></td>
                            <td>$<?php echo number_format($product['price'] ?? 0, 2); ?></td>
                            <td><?php echo (int)($product['quantity'] ?? 0); ?></td>
                            <td class="action-btns">
                                <a href="edit_product.php?id=<?php echo htmlspecialchars($product['id'] ?? ''); ?>" class="edit-btn"><i class="ri-edit-line"></i> تعديل</a>
                                <form action="delete_product.php" method="POST" style="display: inline-block;" onsubmit="return confirm('هل أنت متأكد من حذف المنتج: <?php echo htmlspecialchars($product['name'] ?? ''); ?>؟');">
                                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id'] ?? ''); ?>">
                                    <button type="submit" class="delete-btn"><i class="ri-delete-bin-line"></i> حذف</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

    </div>

    <script>
        // ... نفس كود JavaScript الخاص بمعالجة إضافة المنتج (Fetch API) من admin.html
        document.getElementById('productForm').addEventListener('submit', function(e) {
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
                
                if (data.includes('تم حفظ المنتج بنجاح')) {
                    messageDiv.className = 'message success';
                    form.reset(); 
                    // إعادة تحميل الصفحة لرؤية المنتج الجديد في الجدول
                    setTimeout(() => {
                        window.location.href = 'admin.php?status=added';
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

        // منطق تبديل الأقسام (Tabs)
        document.addEventListener('DOMContentLoaded', () => {
            const tabs = document.querySelectorAll('.tab-btn');
            const contents = document.querySelectorAll('.tab-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const targetId = tab.getAttribute('data-tab');

                    // إزالة حالة النشط من الكل
                    tabs.forEach(t => t.classList.remove('active'));
                    contents.forEach(c => c.classList.remove('active'));

                    // إضافة حالة النشط للعنصر المحدد
                    tab.classList.add('active');
                    document.getElementById(targetId).classList.add('active');
                });
            });

            // تفعيل التاب الأول كافتراضي، أو إذا كان هناك رسالة حالة
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('status')) {
                // إذا كان هناك حالة (نجاح/حذف/تعديل)، ابقِ على نفس التاب، وهو عادةً إدارة المنتجات
                document.querySelector('.tab-btn[data-tab="manage-products"]').click();
            } else {
                // تفعيل التاب الأول عند تحميل الصفحة
                document.querySelector('.tab-btn.active').click();
            }
        });
    </script>
</body>
</html>
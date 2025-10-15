<?php
// إيقاف عرض جميع الأخطاء والتحذيرات
error_reporting(0);
ini_set('display_errors', 0);

$orders_file = 'orders.json';

// قراءة كل الطلبات من ملف JSON
$all_orders = [];
if (file_exists($orders_file) && filesize($orders_file) > 0) {
    $json_data = file_get_contents($orders_file);
    $all_orders = json_decode($json_data, true);
    if ($all_orders === null) {
        $all_orders = [];
    }
}

// قلب ترتيب الطلبات لعرض الأحدث (التي تحتاج معالجتها) أولاً
$all_orders = array_reverse($all_orders);

// دالة لمساعدتنا في عرض حالة الطلب بتنسيق لوني
function getStatusDisplay($status) {
    $map = [
        'قيد المراجعة' => ['label' => 'قيد المراجعة', 'class' => 'pending'],
        'قيد التنفيذ' => ['label' => 'قيد التنفيذ', 'class' => 'processing'],
        'تم الشحن' => ['label' => 'تم الشحن', 'class' => 'shipped'],
        'تم التوصيل' => ['label' => 'تم التوصيل', 'class' => 'delivered'],
        'ملغي' => ['label' => 'ملغي', 'class' => 'cancelled'],
    ];
    // لتمييز طريقة الدفع في حالة الدفع عند الاستلام
    if ($status === 'cash_on_delivery') {
        return ['label' => 'الدفع عند الاستلام', 'class' => 'cash'];
    }
    return $map[$status] ?? ['label' => $status, 'class' => 'default'];
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الإدارة - إدارة الطلبات</title>
    <link rel="stylesheet" href="style.css"> 
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    
    <style>
        /* التنسيقات الإدارية */
        body { background-color: #f1f5f9; direction: rtl; }
        .admin-orders-container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 30px;
            background: var(--bg-color);
            border-radius: 15px;
            box-shadow: var(--shadow-light);
        }
        .admin-orders-container h1 {
            text-align: center;
            color: var(--text-color);
            margin-bottom: 30px;
            font-size: var(--h2-font);
            border-bottom: 3px solid var(--main-color);
            padding-bottom: 10px;
        }
        .order-card-admin {
            border: 1px solid #e2e8f0;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        .order-header-admin {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 10px;
            margin-bottom: 15px;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--other-color);
            border-bottom: 1px solid #f1f5f9;
        }
        .order-header-admin span:first-child { color: var(--main-color); }
        
        .shipping-details {
            border: 2px dashed #f59e0b; /* لون التمييز للشحن */
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            background-color: #fffbeb; /* خلفية صفراء فاتحة */
        }
        .shipping-details h2 {
            margin-bottom: 10px;
            font-size: 1.3rem;
            color: #d97706;
        }
        .shipping-details p {
            font-size: 1rem;
            line-height: 1.8;
        }
        .shipping-details strong {
            display: inline-block;
            width: 140px; /* زيادة لعرض النص */
            color: var(--text-color);
            font-weight: 600;
        }
        
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .products-table th, .products-table td {
            border: 1px solid #e2e8f0;
            padding: 10px;
            text-align: right;
            font-size: 0.95rem;
        }
        .products-table th {
            background-color: #f8fafc;
            font-weight: 700;
            color: var(--other-color);
        }
        
        .status-tag {
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 5px;
            color: var(--bg-color);
            font-size: 0.9rem;
            display: inline-block;
        }
        /* ألوان حالات الطلب */
        .status-pending { background-color: #f59e0b; }
        .status-processing { background-color: #3b82f6; } 
        .status-shipped { background-color: #10b981; }
        .status-delivered { background-color: #059669; }
        .status-cancelled { background-color: #ef4444; }
        .status-cash { background-color: #1e40af; } /* لون إضافي لتمييز طريقة الدفع */

        .no-orders {
            text-align: center;
            font-size: 1.5rem;
            color: #94a3b8;
            padding: 50px;
        }

    </style>
</head>
<body>
    <div class="admin-orders-container">
        <h1>إدارة ومعالجة طلبات العملاء</h1>

        <?php if (!empty($all_orders)): ?>
            <?php foreach ($all_orders as $order): 
                $status_info = getStatusDisplay($order['status'] ?? 'قيد المراجعة');
                $payment_info = getStatusDisplay($order['payment_method'] ?? 'cash_on_delivery');
            ?>
                <div class="order-card-admin">
                    <div class="order-header-admin">
                        <span>الطلب رقم: #<?php echo htmlspecialchars($order['order_id'] ?? 'N/A'); ?></span>
                        <div>
                            <span>الحالة: 
                                <span class="status-tag status-<?php echo $status_info['class']; ?>"><?php echo $status_info['label']; ?></span>
                            </span>
                            <span style="margin-right: 20px;">الدفع: 
                                <span class="status-tag status-<?php echo $payment_info['class']; ?>"><?php echo $payment_info['label']; ?></span>
                            </span>
                        </div>
                    </div>
                    
                    <div class="shipping-details">
                        <h2><i class="ri-truck-line"></i> بيانات الشحن المطلوبة:</h2>
                        
                        <p><strong>اسم العميل:</strong> <?php echo htmlspecialchars($order['customer_name'] ?? 'N/A'); ?></p>
                        <p><strong>رقم الهاتف:</strong> <a href="tel:<?php echo htmlspecialchars($order['phone'] ?? ''); ?>" style="color: #1e40af; text-decoration: none;"><?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?></a></p>
                        <p><strong>البريد الإلكتروني:</strong> <a href="mailto:<?php echo htmlspecialchars($order['email'] ?? ''); ?>" style="color: #1e40af; text-decoration: none;"><?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?></a></p>
                        
                        <p><strong>العنوان التفصيلي:</strong> <?php echo htmlspecialchars($order['address'] ?? 'N/A'); ?></p>
                        <p><strong>المدينة/المنطقة:</strong> <?php echo htmlspecialchars($order['city'] ?? 'N/A'); ?></p>
                        
                        <p style="margin-top: 10px;">**الإجمالي النهائي للطلب: <strong><?php echo number_format($order['total_amount'] ?? 0, 2) . ' SAR'; ?></strong>**</p>
                    </div>

                    <?php if (!empty($order['products'])): ?>
                        <h2>المنتجات المطلوبة:</h2>
                        <table class="products-table">
                            <thead>
                                <tr>
                                    <th>اسم المنتج</th>
                                    <th>الكمية</th>
                                    <th>سعر الوحدة</th>
                                    <th>الإجمالي الفرعي</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['products'] as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['name'] ?? 'منتج غير معروف'); ?></td>
                                        <td><?php echo htmlspecialchars($item['quantity'] ?? 1); ?></td>
                                        <td><?php echo number_format($item['price'] ?? 0, 2) . ' SAR'; ?></td>
                                        <td><?php echo number_format($item['total'] ?? 0, 2) . ' SAR'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                    
                    <div style="text-align: left; margin-top: 15px;">
                        <button class="back-btn" style="background-color: #3b82f6; border: none; font-size: 0.9rem;">تغيير الحالة</button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-orders">
                <i class="ri-file-list-3-line" style="font-size: 3rem; display: block; margin-bottom: 10px;"></i>
                <p>لا توجد طلبات جديدة تحتاج معالجة حالياً.</p>
            </div>
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="admin.html" class="back-btn" style="color: #334155; text-decoration: underline;">العودة إلى لوحة الإدارة</a>
        </div>
    </div>
</body>
</html>
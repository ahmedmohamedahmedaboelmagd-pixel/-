<?php
// إيقاف عرض الأخطاء لصفحة العميل
error_reporting(0);
ini_set('display_errors', 0);

// جلب البيانات من رابط URL
$order_id = htmlspecialchars($_GET['order_id'] ?? 'غير محدد');
$customer_name = htmlspecialchars($_GET['customer'] ?? 'عزيزي العميل');
$payment_method = htmlspecialchars($_GET['method'] ?? 'الدفع عند الاستلام');

// دالة بسيطة لعرض طريقة الدفع بشكل واضح
function formatPaymentMethod($method) {
    if ($method === 'cash_on_delivery') {
        return 'الدفع عند الاستلام';
    }
    return 'بطاقة ائتمانية'; // يمكنك تعديلها حسب طرق الدفع المتاحة لديك
}

$method_display = formatPaymentMethod($payment_method);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأكيد الطلب</title>
    <link rel="stylesheet" href="style.css"> 
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        /* تنسيقات خاصة بصفحة التأكيد */
        .confirmation-container {
            max-width: 600px;
            margin: 150px auto 50px;
            padding: 30px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            direction: rtl;
            border-right: 5px solid var(--main-color);
        }
        .confirmation-container h1 {
            color: #10b981; /* لون أخضر للنجاح */
            font-size: 2.2rem;
            margin-bottom: 20px;
        }
        .confirmation-container p {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #334155;
            margin-bottom: 15px;
        }
        .order-details {
            margin-top: 30px;
            padding: 20px;
            background: #f1f5f9;
            border-radius: 10px;
            text-align: right;
            border: 1px dashed #e2e8f0;
        }
        .order-details strong {
            display: block;
            margin-bottom: 8px;
            color: var(--text-color);
            font-size: 1.05rem;
        }
        .back-btn {
            display: inline-block;
            margin-top: 30px;
            padding: 10px 20px;
            background: var(--main-color);
            color: #ffffff;
            border-radius: 8px;
            transition: background 0.3s;
            font-weight: 600;
        }
        .back-btn:hover {
            background: #dc2626; /* ظل أغمق للون الأحمر */
        }
    </style>
</head>
<body>

    <div class="confirmation-container">
        <i class="ri-checkbox-circle-fill" style="font-size: 4rem; color: #10b981; margin-bottom: 15px;"></i>
        <h1>✅ تم استلام طلبك بنجاح!</h1>
        <p>
            شكرًا لك **<?php echo $customer_name; ?>** على ثقتك بمتجرنا.
            <br>
            تم وضع طلبك وسيتم مراجعته وتجهيزه للشحن في أقرب وقت.
        </p>
        
        <div class="order-details">
            <strong>رقم الطلب: <span style="color: var(--main-color);"><?php echo $order_id; ?></span></strong>
            <strong>طريقة الدفع: <?php echo $method_display; ?></strong>
            <strong style="margin-top: 15px; font-size: 0.95rem; color: #64748b;">سيتم التواصل معك لتأكيد تفاصيل الشحن.</strong>
        </div>

        <a href="index.html" class="back-btn">العودة إلى الصفحة الرئيسية</a>
    </div>

</body>
</html><?php
// checkout.php
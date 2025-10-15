<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استكمال الشراء - بيانات الطلب</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    
    <style>
        /* تنسيقات خاصة بصفحة الدفع والنموذج */
        .checkout-container {
            max-width: 800px;
            margin: 150px auto 50px;
            padding: 30px;
            background: var(--bg-color);
            border-radius: 15px;
            box-shadow: var(--shadow-light);
            direction: rtl;
        }
        .checkout-container h1 {
            text-align: center;
            color: var(--text-color);
            margin-bottom: 30px;
            font-size: var(--h2-font);
            border-bottom: 2px solid var(--main-color);
            padding-bottom: 10px;
        }
        /* تنسيقات النموذج - يجب أن تكون موجودة في style.css لديك */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--other-color); }
        .form-group input[type="text"], 
        .form-group input[type="tel"], 
        .form-group input[type="email"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 1rem;
        }
        .form-group input[type="radio"] { margin-left: 10px; }
        .submit-btn {
            display: block;
            width: 100%;
            padding: 15px;
            background: var(--main-color);
            color: var(--bg-color);
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 30px;
        }
        .submit-btn:hover { background: #d93d3d; }
    </style>
    
</head>
<body>
    <header>
        </header>

    <div class="checkout-container">
        <h1>استكمال الشراء</h1>
        
        <form action="process_order.php" method="POST" id="checkoutForm">
            
            <h2>بيانات الشحن</h2>

            <div class="form-group">
                <label for="full_name">الاسم كاملاً:</label>
                <input type="text" id="full_name" name="full_name" required>
            </div>
            
            <div class="form-group">
                <label for="phone">رقم الهاتف (ضروري لشركة الشحن):</label>
                <input type="tel" id="phone" name="phone" pattern="[0-9]{10,15}" required title="يرجى إدخال رقم هاتف صحيح مكون من 10-15 رقماً.">
            </div>

            <div class="form-group">
                <label for="email">البريد الإلكتروني:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="address">العنوان التفصيلي (الشارع، رقم المبنى):</label>
                <input type="text" id="address" name="address" required>
            </div>

            <div class="form-group">
                <label for="city">المدينة/المنطقة:</label>
                <input type="text" id="city" name="city" required>
            </div>
            
            <h2>طريقة الدفع</h2>
            
            <div class="form-group">
                <input type="radio" id="cash_on_delivery" name="payment_method" value="cash_on_delivery" checked>
                <label for="cash_on_delivery">الدفع عند الاستلام</label>
            </div>
            <input type="hidden" name="cart_items_json" id="cartItemsJsonInput" value="">
            
            <div id="cartSummary" style="margin-top: 20px; padding: 15px; border: 1px dashed #ccc; border-radius: 8px;">
                <p style="text-align: center;">جاري تحميل ملخص السلة...</p>
            </div>
            
            <button type="submit" class="submit-btn">تأكيد عملية الدفع</button>
        </form>
    </div>

    <section class="contact">
        </section>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const cartKey = 'shoppingCart';
        const cart = JSON.parse(localStorage.getItem(cartKey) || '[]');
        const cartItemsJsonInput = document.getElementById('cartItemsJsonInput');
        const cartSummary = document.getElementById('cartSummary');
        let totalAmount = 0;

        if (cart.length === 0) {
            cartSummary.innerHTML = '<p style="color: var(--main-color); font-weight: 700;">سلة التسوق فارغة. يرجى إضافة منتجات قبل الدفع.</p>';
            document.querySelector('.submit-btn').disabled = true;
            return;
        }

        let summaryHTML = '<h3>ملخص الطلب:</h3><ul>';
        
        cart.forEach(item => {
            const itemTotal = parseFloat(item.price) * parseInt(item.quantity);
            totalAmount += itemTotal;
            summaryHTML += `
                <li>${item.name} (×${item.quantity}) - ${itemTotal.toFixed(2)} SAR</li>
            `;
        });

        summaryHTML += `</ul>
            <h3 style="margin-top: 15px; border-top: 1px solid #ccc; padding-top: 10px;">الإجمالي النهائي: <span style="color: var(--main-color);">${totalAmount.toFixed(2)} SAR</span></h3>
        `;
        
        cartSummary.innerHTML = summaryHTML;

        // **الجزء الأهم: ملء الحقل المخفي ببيانات السلة قبل الإرسال**
        if (cartItemsJsonInput) {
            cartItemsJsonInput.value = JSON.stringify(cart);
        }
    });
    </script>
</body>
</html>
// =======================================================
// cart.js - منطق إدارة عربة التسوق
// =======================================================

const CART_KEY = 'shoppingCart';
const shippingCost = 10.00; // تكلفة شحن ثابتة افتراضية

// **********************************************
// 1. الدوال المساعدة لإدارة LocalStorage
// **********************************************

/**
 * جلب محتويات العربة من localStorage.
 * @returns {Array} مصفوفة منتجات العربة.
 */
function getCart() {
    try {
        const cartJson = localStorage.getItem(CART_KEY);
        // إذا كان cartJson فارغاً أو خطأ في التحليل، أعد مصفوفة فارغة
        return cartJson ? JSON.parse(cartJson) : [];
    } catch (e) {
        console.error("Error reading cart from localStorage:", e);
        return [];
    }
}

/**
 * حفظ محتويات العربة في localStorage.
 * @param {Array} cart - مصفوفة منتجات العربة.
 */
function saveCart(cart) {
    try {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
    } catch (e) {
        console.error("Error saving cart to localStorage:", e);
    }
}

// **********************************************
// 2. دوال التحكم في العربة
// **********************************************

/**
 * تحديث كمية منتج معين في العربة.
 * @param {string} productId - معرف المنتج.
 * @param {number} change - مقدار التغيير (+1 للزيادة، -1 للنقصان).
 */
function updateQuantity(productId, change) {
    let cart = getCart();
    const itemIndex = cart.findIndex(item => item.id === productId);

    if (itemIndex !== -1) {
        const currentQty = cart[itemIndex].quantity;
        const newQty = currentQty + change;

        if (newQty > 0) {
            cart[itemIndex].quantity = newQty;
        } else {
            // إذا وصلت الكمية للصفر أو أقل، يتم حذف المنتج
            removeItem(productId); // استدعاء دالة الحذف
            return; // إنهاء الدالة بعد الحذف
        }
    }

    saveCart(cart);
    renderCart(); // إعادة رسم العربة بعد التحديث
}

/**
 * حذف منتج بالكامل من العربة.
 * @param {string} productId - معرف المنتج.
 */
function removeItem(productId) {
    let cart = getCart();
    // تصفية العربة لإزالة المنتج
    cart = cart.filter(item => item.id !== productId);

    saveCart(cart);
    renderCart(); // إعادة رسم العربة بعد الحذف
}

// **********************************************
// 3. دالة الرسم والتحديث
// **********************************************

/**
 * رسم محتويات العربة وتحديث المجاميع.
 */
function renderCart() {
    const cart = getCart();
    const cartItemsElement = document.getElementById('cartItems');
    const subTotalElement = document.getElementById('subTotal');
    const grandTotalElement = document.getElementById('grandTotal');
    const emptyMessage = document.getElementById('emptyCartMessage');
    const cartContent = document.getElementById('cartContent');
    
    let subTotal = 0;

    if (!cartItemsElement || !subTotalElement || !grandTotalElement || !emptyMessage || !cartContent) {
        console.error("عنصر (Element) مفقود في DOM، لا يمكن رسم العربة.");
        return;
    }

    cartItemsElement.innerHTML = ''; // تفريغ المحتوى الحالي

    if (cart.length === 0) {
        // إذا كانت العربة فارغة
        emptyMessage.style.display = 'block';
        cartContent.style.display = 'none';
        subTotalElement.textContent = '$0.00';
        // لا يوجد مجموع كلي إذا لم تكن هناك عناصر (أو يمكنك إظهار الشحن فقط)
        grandTotalElement.textContent = '$' + shippingCost.toFixed(2); 
        return;
    }

    // إذا كانت العربة تحتوي على منتجات
    emptyMessage.style.display = 'none';
    cartContent.style.display = 'block';

    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        subTotal += itemTotal;

        // معالجة مسار الصورة (للتناسق مع نظامك: إزالة ..// أو ./ إذا كانت موجودة)
        let imageUrl = item.image;
        if (imageUrl.startsWith('../')) {
            imageUrl = imageUrl.substring(3);
        } else if (imageUrl.startsWith('./')) {
            imageUrl = imageUrl.substring(2);
        }
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>
                <div class="product-info">
                    <img src="${imageUrl}" alt="${item.name}">
                    <span>${item.name}</span>
                </div>
            </td>
            <td>$${item.price.toFixed(2)}</td>
            <td>
                <div class="quantity-control">
                    <button class="qty-btn" data-id="${item.id}" data-change="-1">-</button>
                    <span>${item.quantity}</span>
                    <button class="qty-btn" data-id="${item.id}" data-change="1">+</button>
                </div>
            </td>
            <td>$${itemTotal.toFixed(2)}</td>
            <td>
                <button class="remove-btn" data-id="${item.id}">
                    <i class="ri-delete-bin-line"></i>
                </button>
            </td>
        `;
        cartItemsElement.appendChild(row);
    });

    // تحديث المجاميع
    const grandTotal = subTotal + shippingCost;
    subTotalElement.textContent = '$' + subTotal.toFixed(2);
    grandTotalElement.textContent = '$' + grandTotal.toFixed(2);

    // إضافة مستمعات الأحداث (event listeners) بعد رسم العناصر
    attachEventListeners();
}

/**
 * إضافة مستمعات الأحداث لأزرار الكمية والحذف.
 */
function attachEventListeners() {
    // مستمعات لأزرار الزيادة/النقصان
    document.querySelectorAll('.qty-btn').forEach(button => {
        // نستخدم removeEventListener ثم addEventListener لتجنب تكرار الإضافة
        button.removeEventListener('click', handleQuantityChange);
        button.addEventListener('click', handleQuantityChange);
    });

    // مستمعات لأزرار الحذف
    document.querySelectorAll('.remove-btn').forEach(button => {
        button.removeEventListener('click', handleRemoveItem);
        button.addEventListener('click', handleRemoveItem);
    });
}

/** دالة مساعدة لمعالجة تغيير الكمية */
function handleQuantityChange() {
    const productId = this.getAttribute('data-id');
    const change = parseInt(this.getAttribute('data-change'));
    updateQuantity(productId, change);
}

/** دالة مساعدة لمعالجة حذف المنتج */
function handleRemoveItem() {
    const productId = this.getAttribute('data-id');
    if (confirm('هل أنت متأكد من حذف هذا المنتج من العربة؟')) {
         removeItem(productId);
    }
}


// **********************************************
// 4. نقطة البداية (عند تحميل الصفحة)
// **********************************************

// تشغيل دالة الرسم عند تحميل محتوى الصفحة
document.addEventListener('DOMContentLoaded', renderCart);

// **********************************************
// 5. دالة إضافة منتج (للربط من صفحات المنتجات الأخرى)
// **********************************************

/**
 * دالة يجب استخدامها في صفحات المنتجات (مثل details.php) لإضافة عنصر للعربة.
 * يجب أن تكون متاحة عبر window.addToCart.
 * @param {Object} productDetails - تفاصيل المنتج المراد إضافته (يجب أن يحتوي على id, name, price, image).
 * @param {number} quantity - الكمية المراد إضافتها.
 */
function addToCart(productDetails, quantity = 1) {
    // التحقق من البيانات
    if (!productDetails || !productDetails.id || !productDetails.name || productDetails.price === undefined) {
        console.error("بيانات المنتج غير مكتملة:", productDetails);
        alert('حدث خطأ في بيانات المنتج. لا يمكن الإضافة للعربة.');
        return;
    }
    
    // التأكد من أن الكمية رقم صحيح وموجب
    quantity = parseInt(quantity);
    if (isNaN(quantity) || quantity <= 0) {
        quantity = 1;
    }

    let cart = getCart();
    const itemIndex = cart.findIndex(item => item.id === productDetails.id);

    if (itemIndex !== -1) {
        // المنتج موجود بالفعل، قم بزيادة الكمية
        cart[itemIndex].quantity += quantity;
    } else {
        // المنتج جديد، قم بإضافته
        cart.push({
            id: productDetails.id,
            name: productDetails.name,
            price: parseFloat(productDetails.price),
            image: productDetails.image || 'images/default.jpg', // صورة افتراضية
            quantity: quantity
        });
    }

    saveCart(cart);
    alert('تمت إضافة المنتج "' + productDetails.name + '" إلى العربة! الكمية: ' + quantity);
    
    // (اختياري) يمكنك إضافة تحديث عدد المنتجات في أيقونة العربة هنا.
}

// جعل الدالة متاحة عالميًا لتستطيع استدعاؤها من أي ملف HTML/PHP
window.addToCart = addToCart;
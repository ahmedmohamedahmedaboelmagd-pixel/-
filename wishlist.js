// =======================================================
// wishlist.js - منطق إدارة قائمة المفضلة
// =======================================================

const WISHLIST_KEY = 'productWishlist';

/**
 * جلب محتويات المفضلة من localStorage.
 * @returns {Array} مصفوفة منتجات المفضلة.
 */
function getWishlist() {
    try {
        const listJson = localStorage.getItem(WISHLIST_KEY);
        return listJson ? JSON.parse(listJson) : [];
    } catch (e) {
        console.error("Error reading wishlist from localStorage:", e);
        return [];
    }
}

/**
 * حفظ محتويات المفضلة في localStorage.
 * @param {Array} list - مصفوفة منتجات المفضلة.
 */
function saveWishlist(list) {
    try {
        localStorage.setItem(WISHLIST_KEY, JSON.stringify(list));
    } catch (e) {
        console.error("Error saving wishlist to localStorage:", e);
    }
}

/**
 * التحقق مما إذا كان المنتج موجوداً في المفضلة.
 * @param {string} productId - معرف المنتج.
 * @returns {boolean}
 */
function isInWishlist(productId) {
    const wishlist = getWishlist();
    return wishlist.some(item => item.id === productId);
}

/**
 * إضافة/حذف المنتج من المفضلة وتغيير أيقونة القلب.
 * @param {Object} product - تفاصيل المنتج (id, name, price, image).
 * @param {HTMLElement} element - عنصر الأيقونة الذي تم النقر عليه.
 */
function toggleWishlist(product, element) {
    let wishlist = getWishlist();
    const itemIndex = wishlist.findIndex(item => item.id === product.id);

    if (itemIndex === -1) {
        // إضافة المنتج
        wishlist.push(product);
        if (element) {
            element.classList.remove('ri-heart-line');
            element.classList.add('ri-heart-fill');
            element.style.color = 'var(--main-color)'; // تلوين القلب لتمييزه
        }
        alert('تمت إضافة المنتج "' + product.name + '" إلى المفضلة.');
    } else {
        // حذف المنتج
        wishlist.splice(itemIndex, 1);
        if (element) {
            element.classList.remove('ri-heart-fill');
            element.classList.add('ri-heart-line');
            element.style.color = ''; // إزالة اللون
        }
        alert('تمت إزالة المنتج "' + product.name + '" من المفضلة.');
    }

    saveWishlist(wishlist);
    // إذا كنا في صفحة المفضلة، نحتاج لإعادة الرسم
    if (document.getElementById('wishlistItems')) {
        renderWishlist();
    }
}

/**
 * وظيفة لتحديث حالة أيقونات القلب عند تحميل أي صفحة تحتوي على بطاقات منتجات.
 */
function updateHeartIcons() {
    const heartIcons = document.querySelectorAll('.wishlist-toggle');
    if (!heartIcons.length) return;

    const wishlist = getWishlist();
    
    heartIcons.forEach(icon => {
        try {
            const productData = JSON.parse(icon.getAttribute('data-product'));
            if (wishlist.some(item => item.id === productData.id)) {
                // المنتج موجود في المفضلة
                icon.classList.remove('ri-heart-line');
                icon.classList.add('ri-heart-fill');
                icon.style.color = 'var(--main-color)';
            } else {
                // المنتج غير موجود
                icon.classList.remove('ri-heart-fill');
                icon.classList.add('ri-heart-line');
                icon.style.color = '';
            }
        } catch (e) {
            console.warn("Could not parse product data for wishlist icon:", icon);
        }
    });
}

// رسم قائمة المفضلة (مطلوبة فقط في صفحة wishlist.html)
function renderWishlist() {
    const wishlist = getWishlist();
    const container = document.getElementById('wishlistItems');
    const emptyMessage = document.getElementById('emptyWishlistMessage');
    
    if (!container) return; // تأكد من أننا في صفحة المفضلة

    container.innerHTML = ''; 

    if (wishlist.length === 0) {
        container.style.display = 'none';
        emptyMessage.style.display = 'block';
        return;
    }

    container.style.display = 'grid'; // عرض المنتجات كشبكة
    emptyMessage.style.display = 'none';

    wishlist.forEach(item => {
        // معالجة مسار الصورة للتناسق
        let imageUrl = item.image;
        if (imageUrl.startsWith('../')) {
            imageUrl = imageUrl.substring(3);
        } else if (imageUrl.startsWith('./')) {
            imageUrl = imageUrl.substring(2);
        }
        
        // بناء بطاقة المنتج (Box)
        const box = document.createElement('div');
        box.classList.add('box');
        
        // ** ملاحظة: نحتاج لدمج HTML النظيف هنا ليتناسب مع تنسيق "product-content" **
        box.innerHTML = `
            <div class="box-img">
                <img src="${imageUrl}" alt="${item.name}">
                <div class="icons2">
                    <a 
                        href="javascript:void(0)" 
                        class="ri-heart-fill wishlist-toggle active-fill" 
                        data-product='${JSON.stringify(item)}' 
                        onclick="window.toggleWishlist(JSON.parse(this.getAttribute('data-product')), this)"
                        style="color: var(--main-color);"
                    ></a>
                    <a href="cart.html" class="ri-shopping-bag-3-line"></a>
                    <a href="details.php?id=${item.id}" class="ri-eye-line"></a>
                </div>
            </div>
            <h3>${item.name}</h3>
            <h4>...</h4> <div class="inbox">
                <a href="#" class="price">$${parseFloat(item.price).toFixed(2)}</a>
                <div class="rating"><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-half-line"></i></div>
            </div>
        `;
        container.appendChild(box);
    });
}

// عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', () => {
    // تحديث حالة الأيقونات في جميع صفحات المنتجات
    updateHeartIcons(); 
    
    // إذا كنا في صفحة المفضلة، ابدأ الرسم
    if (document.getElementById('wishlistItems')) {
        renderWishlist();
    }
});

// جعل الدوال متاحة عالميًا لتستطيع استدعاؤها من الـ HTML/PHP
window.getWishlist = getWishlist;
window.toggleWishlist = toggleWishlist;
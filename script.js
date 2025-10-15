const header = document.querySelector("header");

// Sticky Header
window.addEventListener("scroll" , function() {
 header.classList.toggle("sticky", window.scrollY > 0);
} );


// إضافة وظيفة لتشغيل قائمة الجوال (Menu Toggle)
const menuIcon = document.getElementById("menu-line");
const navbar = document.querySelector(".nevbar");

if (menuIcon && navbar) {
    menuIcon.addEventListener("click", () => {
        navbar.classList.toggle("open");
        // تغيير أيقونة القائمة (اختياري)
        if (navbar.classList.contains("open")) {
            menuIcon.classList.remove("ri-menu-line");
            menuIcon.classList.add("ri-close-line");
        } else {
            menuIcon.classList.remove("ri-close-line");
            menuIcon.classList.add("ri-menu-line");
        }
    });
}

// تحقق من وجود مكتبة ScrollReveal قبل استخدامها
if (typeof ScrollReveal !== 'undefined') {
    const sr = ScrollReveal({
        distance: '45px',
        duration: 2700,
        reset: true,
        delay: 400
    });
    
    // تم إضافة تأثيرات ظهور متناسقة على الأقسام الرئيسية
    sr.reveal('.home-text', { delay: 350, origin: 'right' }); 
    sr.reveal('.home-img', { delay: 350, origin: 'left' });  
    sr.reveal('.product, .banner, .contact', { origin: 'bottom' });
}


// ============== منطق معرض صور المنتج (Gallery Logic) - خاص بصفحة details.php =============
// هذا الكود يدير التبديل بين 8 صور و 2 فيديو
const mainImage = document.getElementById('mainProductImage');
const videoFrame = document.getElementById('productVideoFrame');
const thumbnails = document.querySelectorAll('.thumbnail-box'); 

// تأكد من أن العناصر المطلوبة موجودة في الصفحة
if (mainImage && thumbnails.length > 0) {
    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', function() {
            const mediaType = this.getAttribute('data-type');
            const mediaUrl = this.getAttribute('data-url');

            // 1. إزالة حالة النشط من كل الصور المصغرة وإضافتها للمنقر عليها
            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            // 2. إخفاء الكل (الصورة وإطار الفيديو)
            mainImage.style.display = 'none';
            if (videoFrame) {
                // إيقاف الفيديو الحالي عند التبديل لمنع التشغيل في الخلفية
                videoFrame.src = ""; 
                videoFrame.style.display = 'none';
            }

            // 3. عرض الوسيط المطلوب
            if (mediaType === 'image') {
                // عرض الصورة
                mainImage.src = mediaUrl;
                mainImage.style.display = 'block';
            } else if (mediaType === 'video') {
                if (videoFrame) {
                    // عرض الفيديو وبدء التشغيل (عبر تعيين المصدر)
                    videoFrame.src = mediaUrl;
                    videoFrame.style.display = 'block';
                }
            }
        });
    });
    
    // عند تحميل الصفحة، تأكد من عرض الصورة/الوسيط الأول النشط
    const firstActive = document.querySelector('.thumbnail-box.active');
    if (firstActive) {
        // تشغيل حدث النقر لعرض الوسيط الأول تلقائياً في النافذة الرئيسية
        // إذا كان هناك أيقونة فيديو في أول عنصر، سيتم عرضها، وإلا ستكون صورة
        firstActive.click(); 
    }
}
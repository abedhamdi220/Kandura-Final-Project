/**
 * Sidebar Logic for Enhanced UX
 * يفضل استدعاء هذا الملف في نهاية الـ Layout الرئيسي
 */

document.addEventListener("DOMContentLoaded", function() {

    // 1. تعريف العناصر
    const body = document.body;
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    document.body.appendChild(overlay);

    // أزرار التبديل (Toggles)
    const toggles = document.querySelectorAll('.sidebarCollapse');

    // 2. دالة التعامل مع التبديل
    toggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();

            if (window.innerWidth >= 992) {
                // Desktop: Toggle Collapsed Mode
                body.classList.toggle('sidebar-closed');

            } else {
                // Mobile: Toggle Open/Close Overlay
                body.classList.toggle('sidebar-open');
            }
        });
    });

    // 3. إغلاق القائمة عند الضغط على الـ Overlay في الموبايل
    overlay.addEventListener('click', function() {
        body.classList.remove('sidebar-open');
    });
});

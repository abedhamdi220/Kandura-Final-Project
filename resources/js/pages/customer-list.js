/**
 * Customer List Page Script
 * المسار: resources/js/pages/customer-list.js
 *
 * يحتوي على المنطق المشترك بين جميع صفحات عرض العملاء والإداريين (AOS, Fade-in, Pagination, SweetAlert).
 *
 * ملاحظات الاعتمادية:
 * - يجب تحميل مكتبة SweetAlert2 ومكتبة AOS (Animation On Scroll) في ملفات Blade قبل استدعاء هذا الملف.
 * - يجب أن تقوم ملفات Blade بتعريف كائن `window.laravelData` لتمرير رسائل الجلسة (Session messages) للتنبيهات.
 */

document.addEventListener('DOMContentLoaded', function () {
    
    // 1. تهيئة AOS (Animation On Scroll)
    // نتحقق من وجود المكتبة قبل البدء
    if (window.AOS) {
        AOS.init({
            duration: 600,
            easing: 'ease-out-cubic',
            once: true,
            // نستخدم 80 كـ offset كقيمة افتراضية لضمان عمل جيد في معظم الصفحات
            offset: 80 
        });
    }

    // 2. تأثير الظهور التدريجي (Fade In)
    document.querySelectorAll('.fade-in').forEach((el, idx) => {
        // نستخدم setTimeout لإضافة تأخير بسيط بين ظهور العناصر
        setTimeout(() => el.classList.add('show'), 80 * (idx + 1));
    });

    // 3. إعداد التنبيهات (SweetAlert2)
    // نتحقق من وجود المكتبة قبل البدء
    if (typeof Swal !== 'undefined') {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    
        // التحقق من وجود رسائل Session القادمة من Blade عبر window.laravelData
        if (window.laravelData) {
            if (window.laravelData.success) {
                Toast.fire({ icon: 'success', title: window.laravelData.success });
            }
    
            if (window.laravelData.error) {
                Toast.fire({ icon: 'error', title: window.laravelData.error });
            }
        }
    }

    // 4. التعامل مع تغيير عدد العناصر في الصفحة (Pagination)
    const perPageSelect = document.getElementById('perPageSelect');
    if (perPageSelect) {
        perPageSelect.addEventListener('change', function () {
            const form = document.getElementById('filterForm');
            // التأكد من وجود الفورم قبل التعامل معه
            if (form) {
                const urlParams = new URLSearchParams(new FormData(form));
                urlParams.set('page', 1);
                urlParams.set('perPage', this.value);
                window.location.search = urlParams.toString();
            }
        });
    }

    // 5. منطق تأكيد الحذف المشترك (يستخدم في صفحة admins)
    if (typeof Swal !== 'undefined') {
        document.querySelectorAll('.delete-admin, .delete-item').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '{{ __("Are you sure?") }}', // يجب ترجمة هذه العبارات في ملفات اللغة
                    text: '{{ __("This action cannot be undone.") }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: '{{ __("Yes, delete it!") }}',
                    cancelButtonText: '{{ __("Cancel") }}'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    }

    // 6. تهيئة Dropdown Bootstrap (مهم لصفحة الإداريين)
    if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
        // يتم استهداف الدروب داون داخل نطاق محدد إذا لزم الأمر
        document.querySelectorAll('.dropdown-toggle').forEach(dropdownToggleEl => {
             // نستخدم try/catch للتعامل مع أي مشكلة في تهيئة الدروب داون غير المهيأ
            try { new bootstrap.Dropdown(dropdownToggleEl); } catch (e) { /* ignore */ }
        });
    }
});
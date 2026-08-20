// resources/js/admins.js

import AOS from 'aos';
import 'aos/dist/aos.css';
import Swal from 'sweetalert2';

// expose to window if you want to use from console or other scripts
window.AOS = AOS;
window.Swal = Swal;

document.addEventListener('DOMContentLoaded', function () {
    // تهيئة AOS
    try {
        AOS.init({
            duration: 600,
            easing: 'ease-out-cubic',
            once: true,
            offset: 80
        });
    } catch (e) {
        // ignore
    }

    // إضافة تأثير fade-in (fallback أو تكميلي)
    document.querySelectorAll('.fade-in').forEach((el, idx) => {
        setTimeout(() => el.classList.add('show'), 80 * (idx + 1));
    });

    // SweetAlert2: استبدال confirm بفورم حذف أنيق
    document.querySelectorAll('form.delete-admin').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: window.ADMIN_I18N?.confirmTitle || 'Are you sure?',
                text: window.ADMIN_I18N?.confirmText || 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: window.ADMIN_I18N?.confirmYes || 'Yes, delete it!',
                cancelButtonText: window.ADMIN_I18N?.cancel || 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // إرسال الفورم
                    form.submit();
                }
            });
        });
    });

    // Toast عند وجود flash message من السيرفر (تُمرّر عبر window.ADMIN_FLASH)
    try {
        const flash = window.ADMIN_FLASH || {};
        if (flash.success) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: flash.success,
                showConfirmButton: false,
                timer: 2200,
                timerProgressBar: true
            });
        }
        if (flash.error) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: flash.error,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }
    } catch (e) {
        // ignore
    }
});

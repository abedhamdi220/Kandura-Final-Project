// UX IMPROVEMENT: تحميل أسرع وتجربة مستخدم أفضل
// استبدال load event بـ DOMContentLoaded ليظهر المحتوى بشكل أسرع دون انتظار الصور الثقيلة
window.addEventListener("DOMContentLoaded", function() {

    var load_screen = document.getElementById("load_screen");

    // إضافة تأثير تلاشي ناعم
    load_screen.style.transition = "opacity 0.5s ease";
    load_screen.style.opacity = "0";

    setTimeout(function(){
        if(load_screen.parentNode) {
            load_screen.parentNode.removeChild(load_screen);
        }
    }, 500); // إزالة العنصر بعد انتهاء حركة التلاشي

    // ... باقي كود الإعدادات (Layout Settings) كما هو ...
    var layoutName = 'Horizontal Light Menu';
    var settingsObject = {
        admin: 'Cork Admin Template',
        settings: {
            layout: {
                name: layoutName,
                toggle: true,
                darkMode: false,
                boxed: true,
                logo: {
                    darkLogo: '../src/assets/img/logo.svg',
                    lightLogo: '../src/assets/img/logo2.svg'
                }
            }
        },
        reset: false
    }

    let corkThemeObject = settingsObject;

    if (settingsObject.reset) {
        sessionStorage.clear()
    }

    if (sessionStorage.length === 0) {
        corkThemeObject = settingsObject;
    } else {
        let getcorkThemeObject = sessionStorage.getItem("theme");
        if (getcorkThemeObject !== null) {
            let ParsedObject = JSON.parse(getcorkThemeObject);
            if (ParsedObject.admin === 'Cork Admin Template' && ParsedObject.settings.layout.name === layoutName) {
                corkThemeObject = ParsedObject;
            } else {
                corkThemeObject = settingsObject;
            }
        } else {
            corkThemeObject = settingsObject;
        }
    }

    // تطبيق الثيم (Dark/Light)
    if (corkThemeObject.settings.layout.darkMode) {
        sessionStorage.setItem("theme", JSON.stringify(corkThemeObject));
        let getParseObject = JSON.parse(sessionStorage.getItem("theme"));
        if (getParseObject.settings.layout.darkMode) {
            document.body.classList.add('dark');
        }
    } else {
        sessionStorage.setItem("theme", JSON.stringify(corkThemeObject));
        let getParseObject = JSON.parse(sessionStorage.getItem("theme"));
        if (!getParseObject.settings.layout.darkMode) {
            document.body.classList.remove('dark');
        }
    }

    // تطبيق التخطيط (Boxed/Full)
    if (corkThemeObject.settings.layout.boxed) {
        sessionStorage.setItem("theme", JSON.stringify(corkThemeObject));
        let getParseObject = JSON.parse(sessionStorage.getItem("theme"));
        if (getParseObject.settings.layout.boxed) {
            if (document.body.getAttribute('layout') !== 'full-width') {
                document.body.classList.add('layout-boxed');
                if (document.querySelector('.middle-content')) {
                    document.querySelector('.middle-content').classList.add('container-xxl');
                }
            } else {
                document.body.classList.remove('layout-boxed');
                if (document.querySelector('.middle-content')) {
                    document.querySelector('.middle-content').classList.remove('container-xxl');
                }
            }
        }
    } else {
        sessionStorage.setItem("theme", JSON.stringify(corkThemeObject));
        let getParseObject = JSON.parse(sessionStorage.getItem("theme"));
        if (!getParseObject.settings.layout.boxed) {
            if (document.body.getAttribute('layout') !== 'boxed') {
                document.body.classList.remove('layout-boxed');
                if (document.querySelector('.middle-content')) {
                    document.querySelector('.middle-content').classList.remove('container-xxl');
                }
            } else {
                document.body.classList.add('layout-boxed');
                if (document.querySelector('.middle-content')) {
                    document.querySelector('.middle-content').classList.add('container-xxl');
                }
            }
        }
    }
});

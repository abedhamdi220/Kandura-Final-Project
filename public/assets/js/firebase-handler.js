// هذا الملف يحتوي على كود ربط الواجهة مع السيرفر ومعالجة الإشعارات
import { initializeApp } from "https://www.gstatic.com/firebasejs/9.23.0/firebase-app.js";
import { getMessaging, getToken, onMessage } from "https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging.js";

// 1. إعدادات Firebase
const firebaseConfig = {
 apiKey: "AIzaSyCfhjs7pCvD8r3oTTQLMVziW4GxH_2UtgA",
  authDomain: "lravel-realtime.firebaseapp.com",
  projectId: "lravel-realtime",
  storageBucket: "lravel-realtime.firebasestorage.app",
  messagingSenderId: "716239572653",
  appId: "1:716239572653:web:8e15bc12f7ac28e06d4024",
  measurementId: "G-JVPBSGEG0K"
};

// تهيئة التطبيق
const app = initializeApp(firebaseConfig);
const messaging = getMessaging(app);

// هام جداً: استبدل هذا بالمفتاح الحقيقي من إعدادات مشروعك في Firebase Console -> Cloud Messaging -> Web Push certificates
const vapidKey = "BFkYjg4R9UMqcgaOm4opC1ZVQfussqDPp30xKL-I1sbzrgKs7_6e0cWW01UhKxCjhud49tq3HfbOTpJCRggGEdU"; 

// 2. دالة طلب الصلاحية والحصول على التوكن
async function requestPermission() {
    console.log('Checking notification permission...');
    try {
        const permission = await Notification.requestPermission();
        if (permission === 'granted') {
            console.log('Permission granted. Registering Service Worker...');

            // 1. تسجيل السيرفس وركر يدوياً والتأكد من جاهزيته
            const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js', {
                scope: '/'
            });
            
            // الانتظار حتى يصبح الـ Service Worker نشطاً
            await navigator.serviceWorker.ready;

            console.log('Service Worker ready. Retrieving token...');

            // 2. الحصول على التوكن مع ربطه بالتسجيل الحالي
            const currentToken = await getToken(messaging, { 
                vapidKey: vapidKey,
                serviceWorkerRegistration: registration 
            });
            
            if (currentToken) {
                console.log('Token generated:', currentToken);
                sendTokenToServer(currentToken);
            } else {
                console.warn('No registration token available. Check VAPID key.');
            }
        } else {
            console.warn('Permission denied by user.');
        }
    } catch (err) {
        // إذا استمر الخطأ هنا، فالمشكلة في المتصفح أو الشبكة
        console.error('FCM Registration Error:', err);
    }
}

// 3. دالة إرسال التوكن إلى الـ Backend
function sendTokenToServer(token) {
    // تم التعديل: إزالة /api لأننا نستخدم web.php الآن
    // الرابط يجب أن يطابق ما هو موجود في web.php (prefix: admin)
    fetch('/admin/device-token', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ 
            device_token: token 
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`Network response was not ok: ${response.status}`);
        }
        console.log('Token sent to server successfully.');
    })
    .catch(err => {
        console.error('Error sending token to server:', err);
    });
}

// 4. الاستماع للرسائل والإشعار مفتوح (Foreground)
// تم التحديث لضمان ظهور الإشعار للمستخدم
onMessage(messaging, (payload) => {
    console.log('Message received. ', payload);
    
    const notificationTitle = payload.notification.title;
    const notificationOptions = {
        body: payload.notification.body,
        icon: '/favicon.ico'
    };

    // الخيار 1: استخدام تنبيه المتصفح الرسمي حتى لو الموقع مفتوح (مدعوم في بعض المتصفحات)
    if (Notification.permission === "granted") {
        new Notification(notificationTitle, notificationOptions);
    }
    
    // الخيار 2 (احتياطي): إظهار نافذة منبثقة أو Toast داخل الموقع
    // يمكنك استبدال alert بمكتبة مثل SweetAlert او Toastr لشكل أجمل
    // alert(`${notificationTitle}: ${notificationOptions.body}`);
    
    // مثال بسيط لإنشاء بانر يظهر في أعلى الصفحة
    showInAppNotification(notificationTitle, notificationOptions.body);
});

// دالة مساعدة لإظهار إشعار داخل الصفحة
function showInAppNotification(title, body) {
    const div = document.createElement('div');
    div.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #333; color: #fff; padding: 15px; border-radius: 5px; z-index: 9999; box-shadow: 0 4px 6px rgba(0,0,0,0.1); animation: slideIn 0.5s;';
    div.innerHTML = `<strong>${title}</strong><br>${body}`;
    document.body.appendChild(div);
    
    setTimeout(() => {
        div.remove();
    }, 5000); // يختفي بعد 5 ثواني
}

requestPermission();
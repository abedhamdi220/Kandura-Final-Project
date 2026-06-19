importScripts('https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.22.0/firebase-messaging-compat.js');

// 1. إعدادات فايربيز (نفس الإعدادات الموجودة في الـ Frontend Console)
const firebaseConfig = {
    apiKey: "AIzaSyCfhjs7pCvD8r3oTTQLMVziW4GxH_2UtgA",
  authDomain: "lravel-realtime.firebaseapp.com",
  projectId: "lravel-realtime",
  storageBucket: "lravel-realtime.firebasestorage.app",
  messagingSenderId: "716239572653",
  appId: "1:716239572653:web:8e15bc12f7ac28e06d4024",
  measurementId: "G-JVPBSGEG0K"
};

// 2. تهيئة التطبيق في الخلفية
firebase.initializeApp(firebaseConfig);

// 3. استرجاع خدمة الرسائل
const messaging = firebase.messaging();

// 4. التعامل مع الإشعارات أثناء عمل التطبيق في الخلفية
messaging.onBackgroundMessage(function(payload) {
    console.log('[firebase-messaging-sw.js] Received background message ', payload);

    const notificationTitle = payload.notification.title;
    const notificationOptions = {
        body: payload.notification.body,
        icon: '/favicon.ico', // مسار أيقونة التطبيق
        data: payload.data
    };

    self.registration.showNotification(notificationTitle, notificationOptions);
});

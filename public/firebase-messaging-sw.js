// هذا الملف يجب أن يكون داخل مجلد public مباشرة
// public/firebase-messaging-sw.js

importScripts('https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging-compat.js');

// 1. إعدادات Firebase (يجب استبدالها ببيانات مشروعك من Firebase Console)
const firebaseConfig = {
   apiKey: "AIzaSyCfhjs7pCvD8r3oTTQLMVziW4GxH_2UtgA",
  authDomain: "lravel-realtime.firebaseapp.com",
  projectId: "lravel-realtime",
  storageBucket: "lravel-realtime.firebasestorage.app",
  messagingSenderId: "716239572653",
  appId: "1:716239572653:web:8e15bc12f7ac28e06d4024",
  measurementId: "G-JVPBSGEG0K"
};

// 2. تهيئة Firebase في الـ Service Worker
firebase.initializeApp(firebaseConfig);

const messaging = firebase.messaging();

// 3. معالجة الرسائل في الخلفية (Background Messages)
messaging.onBackgroundMessage(function(payload) {
    console.log('[firebase-messaging-sw.js] Received background message ', payload);
    
    // تخصيص الإشعار الذي يظهر للمستخدم
    const notificationTitle = payload.notification.title;
    const notificationOptions = {
        body: payload.notification.body,
        icon: '/favicon.ico', // مسار أي أيقونة تريدها
        data: payload.data
    };

    self.registration.showNotification(notificationTitle, notificationOptions);
});
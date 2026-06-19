import { initializeApp } from "https://www.gstatic.com/firebasejs/9.23.0/firebase-app.js";
import { getMessaging, getToken, onMessage } from "https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging.js";

const firebaseConfig = {
 apiKey: "AIzaSyCfhjs7pCvD8r3oTTQLMVziW4GxH_2UtgA",
  authDomain: "lravel-realtime.firebaseapp.com",
  projectId: "lravel-realtime",
  storageBucket: "lravel-realtime.firebasestorage.app",
  messagingSenderId: "716239572653",
  appId: "1:716239572653:web:8e15bc12f7ac28e06d4024",
  measurementId: "G-JVPBSGEG0K"
};

const app = initializeApp(firebaseConfig);
const messaging = getMessaging(app);
const vapidKey = "BFkYjg4R9UMqcgaOm4opC1ZVQfussqDPp30xKL-I1sbzrgKs7_6e0cWW01UhKxCjhud49tq3HfbOTpJCRggGEdU";

async function requestPermission() {
    if (!('Notification' in window)) {
        console.log('This browser does not support notifications.');
        return;
    }

    try {
        const permission = await Notification.requestPermission();
        if (permission === 'granted') {
            const registration = await navigator.serviceWorker.register('/firebase-messaging-sw.js');
            await navigator.serviceWorker.ready;

            const token = await getToken(messaging, {
                vapidKey: vapidKey,
                serviceWorkerRegistration: registration
            });

            if (token) {
                console.log('FCM Token:', token);
                saveTokenToServer(token);
            }
        }
    } catch (error) {
        console.error('Error in FCM setup:', error);
    }
}

function saveTokenToServer(token) {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!csrf) return;

    fetch('/admin/device-token', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({ device_token: token })
    }).then(res => console.log('Token synced with server'));
}

onMessage(messaging, (payload) => {
    console.log('Message received: ', payload);
    if (window.Swal) {
        Swal.fire({
            title: payload.notification.title,
            text: payload.notification.body,
            icon: 'info'
        });
    }
});

requestPermission();

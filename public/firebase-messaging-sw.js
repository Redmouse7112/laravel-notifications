importScripts('https://www.gstatic.com/firebasejs/10.12.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.12.0/firebase-messaging-compat.js');

firebase.initializeApp({
  apiKey: "AIzaSyAlK3hyTM5KfYoNboPEhS_xgcnXsdmJWww",
  authDomain: "laravel-notifications-f6de2.firebaseapp.com",
  projectId: "laravel-notifications-f6de2",
  messagingSenderId: "477804544652",
  appId: "1:477804544652:web:ae2bc8cb570bf8afdb31a9"
});

const messaging = firebase.messaging();

messaging.onBackgroundMessage(payload => {
  self.registration.showNotification(
    payload.notification.title,
    {
      body: payload.notification.body,
      icon: '/icon.png'
    }
  );
});

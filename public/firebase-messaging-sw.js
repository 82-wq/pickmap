importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');

firebase.initializeApp({
    apiKey: "AIzaSyCp80XKQT4Tdw8VcJkTWv0-PyhSYZqYtBY",
    projectId: "pickmap-new",
    messagingSenderId: "53952687001",
    appId: "1:53952687001:web:b8265f21bb6fa5b87e4108",
});

const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function({data:{title,body,icon}}) {
    return self.registration.showNotification(title,{body,icon});
});

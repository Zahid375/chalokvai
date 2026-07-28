/* Firebase messaging service worker */
importScripts('https://www.gstatic.com/firebasejs/10.7.1/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.7.1/firebase-messaging-compat.js');

'use strict';

// Firebase config (public values)
const firebaseConfig = {
    apiKey: "AIzaSyCSYQfcEsWjH3W5rKZuHFwccBu40UsXcFA",
    authDomain: "godriver-edf94.firebaseapp.com",
    projectId: "godriver-edf94",
    storageBucket: "godriver-edf94.firebasestorage.app",
    messagingSenderId: "914133858302",
    appId: "1:914133858302:web:aaae37c05f695c864a72af",
    measurementId: "G-SPC3SC4GK5"
};

try {
    firebase.initializeApp(firebaseConfig);
    const messaging = firebase.messaging();

    // Ensure the service worker takes control immediately after activation
    self.addEventListener('install', (event) => {
        self.skipWaiting();
    });
    self.addEventListener('activate', (event) => {
        event.waitUntil(self.clients.claim());
    });

    // Handle background messages
    messaging.onBackgroundMessage(function (payload) {
        let title = (payload.notification && payload.notification.title) || payload.title || 'Notification';
        let body = (payload.notification && payload.notification.body) || payload.body || '';
        let icon = (payload.notification && payload.notification.icon) || '/favicon.ico';
        let data = payload.data || payload || {};

        const options = {
            body: body,
            icon: icon,
            data: data,
            badge: icon
        };
        self.registration.showNotification(title, options);
    });

} catch (e) {
    console.error('Firebase init failed:', e);
    // If Firebase scripts failed to load or init, fallback to a minimal push handler
    self.addEventListener('push', function (event) {
        let payload = {};
        try {
            payload = event.data ? event.data.json() : {};
        } catch (err) {
            payload = {};
        }
        const title = (payload.notification && payload.notification.title) || payload.title || 'Notification';
        const body = (payload.notification && payload.notification.body) || payload.body || '';
        const icon = (payload.notification && payload.notification.icon) || '/favicon.ico';
        const data = payload.data || payload || {};
        const options = {
            body: body,
            icon: icon,
            data: data,
            badge: icon
        };
        event.waitUntil(self.registration.showNotification(title, options));
    });
}

// Global click listener for all notifications
self.addEventListener('notificationclick', function (event) {
    event.notification.close();
    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
            // Check for url or click_action in data
            const url = (event.notification.data && (event.notification.data.url || event.notification.data.click_action)) || '/';

            // If a window is already open, focus it
            for (let i = 0; i < clientList.length; i++) {
                const client = clientList[i];
                if (client.url && client.url.includes(url) && 'focus' in client) {
                    return client.focus();
                }
            }
            // Otherwise open a new window
            if (clients.openWindow) {
                return clients.openWindow(url);
            }
        })
    );
});


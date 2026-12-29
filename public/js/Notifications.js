/**
 * Real time notifications for the admin panel.
 *
 * Everything here is optional: with no Pusher key the page still works and
 * only the notifications saved in the browser are shown.
 */
(function () {
    'use strict';

    function formatDate(dateString) {
        return typeof dayjs === 'function'
            ? dayjs(dateString).format('MMMM D, YYYY h:mm A')
            : dateString;
    }

    function notificationMenu() {
        return document.querySelector('.dropdown-menu.dropdown-menu-lg.dropdown-menu-right');
    }

    function saveNotification(data) {
        var notifications = JSON.parse(localStorage.getItem('notifications')) || [];

        if (notifications.some(function (notification) {
            return notification.article.id === data.article.id;
        })) {
            return;
        }

        notifications.push(data);
        localStorage.setItem('notifications', JSON.stringify(notifications));
    }

    function removeNotificationFromLocalStorage(id) {
        var notifications = JSON.parse(localStorage.getItem('notifications')) || [];
        notifications = notifications.filter(function (notification) {
            return notification.article.id !== id;
        });
        localStorage.setItem('notifications', JSON.stringify(notifications));
    }

    function attachClickListener(id) {
        var notificationElement = document.querySelector('[data-id="' + id + '"]');
        if (!notificationElement) {
            return;
        }

        notificationElement.addEventListener('click', function () {
            removeNotificationFromLocalStorage(id);

            var badge = document.querySelector('.navbar-badge');
            if (!badge) {
                return;
            }

            var currentCount = parseInt(badge.getAttribute('data-count'), 10) || 0;
            var next = Math.max(currentCount - 1, 0);
            badge.setAttribute('data-count', next);
            badge.textContent = next;
        });
    }

    function updateNotifications(data) {
        var menu = notificationMenu();
        if (!menu || !data || !data.article) {
            return;
        }

        if (document.querySelector('[data-id="' + data.article.id + '"]')) {
            return;
        }

        var newNotification = document.createElement('div');
        newNotification.innerHTML =
            '<div class="dropdown-divider"></div>' +
            '<a href="' + data.article.url + '" class="dropdown-item d-flex scrollbar-container" data-id="' + data.article.id + '">' +
            '<i class="fas fa-envelope mr-2"></i>' +
            '<div class="mr-3">' +
            '<h3 class="dropdown-item-title">' + data.article.title + '</h3>' +
            '<p class="text-sm text-muted">' + data.article.author + '</p>' +
            '<span class="float-right text-muted text-sm">' + formatDate(data.article.created_at) + '</span>' +
            '</div>' +
            '</a>';

        while (newNotification.firstChild) {
            menu.insertBefore(newNotification.firstChild, menu.firstChild);
        }

        attachClickListener(data.article.id);
        saveNotification(data);

        var badge = document.querySelector('.navbar-badge');
        if (!badge) {
            return;
        }

        var currentCount = parseInt(badge.getAttribute('data-count'), 10) || 0;
        badge.setAttribute('data-count', currentCount + 1);
        badge.textContent = currentCount + 1;
    }

    function loadNotifications() {
        var notifications = JSON.parse(localStorage.getItem('notifications')) || [];
        notifications.forEach(function (notification) {
            if (!document.querySelector('[data-id="' + notification.article.id + '"]')) {
                updateNotifications(notification);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', loadNotifications);

    if (typeof Pusher === 'undefined') {
        return;
    }

    Pusher.logToConsole = false;

    var pusher = new Pusher('117e9cb180fd3b91cf23', {
        cluster: 'mt1',
    });

    pusher.subscribe('my-channel').bind('my-event', function (data) {
        updateNotifications(data);
    });
})();

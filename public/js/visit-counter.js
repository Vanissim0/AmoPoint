(function () {
    'use strict';

    var config = window.AmoPointVisitCounter || {};
    var endpoint = config.endpoint || (window.location.origin + '/api/visits');
    var storageKey = config.storageKey || 'amopoint_visitor_uid';

    function uuid() {
        if (window.crypto && typeof window.crypto.randomUUID === 'function') {
            return window.crypto.randomUUID();
        }

        return 'visitor-' + Date.now() + '-' + Math.random().toString(16).slice(2);
    }

    function visitorUid() {
        try {
            var existing = window.localStorage.getItem(storageKey);

            if (existing) {
                return existing;
            }

            var next = uuid();
            window.localStorage.setItem(storageKey, next);

            return next;
        } catch (error) {
            return uuid();
        }
    }

    function deviceType() {
        var ua = navigator.userAgent.toLowerCase();

        if (ua.indexOf('ipad') !== -1 || ua.indexOf('tablet') !== -1) {
            return 'tablet';
        }

        if (ua.indexOf('mobi') !== -1 || ua.indexOf('android') !== -1 || ua.indexOf('iphone') !== -1) {
            return 'mobile';
        }

        return 'desktop';
    }

    function geoData() {
        return fetch('https://ipapi.co/json/', { credentials: 'omit' })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Geo lookup failed');
                }

                return response.json();
            })
            .catch(function () {
                return {};
            });
    }

    function send(payload) {
        var body = JSON.stringify(payload);

        if (navigator.sendBeacon) {
            var blob = new Blob([body], { type: 'application/json' });

            if (navigator.sendBeacon(endpoint, blob)) {
                return;
            }
        }

        fetch(endpoint, {
            method: 'POST',
            mode: 'cors',
            credentials: 'omit',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: body
        }).catch(function () {});
    }

    geoData().then(function (geo) {
        send({
            visitor_uid: visitorUid(),
            ip: geo.ip || null,
            city: geo.city || null,
            device: deviceType(),
            user_agent: navigator.userAgent,
            page_url: window.location.href,
            referrer: document.referrer || null
        });
    });
})();

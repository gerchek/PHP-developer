(function () {
    'use strict';

    var endpoint = (function () {
        var scripts = document.getElementsByTagName('script');
        for (var i = scripts.length - 1; i >= 0; i--) {
            var src = scripts[i].src || '';
            if (src.indexOf('tracker.js') !== -1) {
                return src.replace(/tracker\.js.*$/, 'api/track');
            }
        }
        return window.__VISIT_TRACKER_ENDPOINT__ || '/api/track';
    })();

    function deviceType(ua) {
        if (!ua) return 'unknown';
        if (/bot|crawler|spider|slurp|googlebot|bingbot|yandex/i.test(ua)) return 'bot';
        if (/iPad|Tablet/i.test(ua)) return 'tablet';
        if (/Mobile|Android|iPhone|iPod/i.test(ua)) return 'mobile';
        return 'desktop';
    }

    function browser(ua) {
        if (/Edg(e|A|iOS)?\//i.test(ua)) return 'Edge';
        if (/OPR\/|Opera/i.test(ua))      return 'Opera';
        if (/YaBrowser/i.test(ua))        return 'Yandex';
        if (/Firefox\//i.test(ua))        return 'Firefox';
        if (/Chrome\//i.test(ua))         return 'Chrome';
        if (/Safari\//i.test(ua))         return 'Safari';
        return 'Other';
    }

    function os(ua) {
        if (/Windows NT/i.test(ua))           return 'Windows';
        if (/iPhone|iPad|iPod|iOS/i.test(ua)) return 'iOS';
        if (/Android/i.test(ua))              return 'Android';
        if (/Mac OS X|Macintosh/i.test(ua))   return 'macOS';
        if (/Linux/i.test(ua))                return 'Linux';
        return 'Other';
    }

    var ua = navigator.userAgent || '';
    var data = {
        url: location.href,
        referrer: document.referrer || null,
        client_device:  deviceType(ua),
        client_browser: browser(ua),
        client_os:      os(ua)
    };

    function send(payload) {
        var json = JSON.stringify(payload);
        try {
            if (navigator.sendBeacon) {
                var blob = new Blob([json], { type: 'application/json' });
                if (navigator.sendBeacon(endpoint, blob)) return;
            }
            var xhr = new XMLHttpRequest();
            xhr.open('POST', endpoint, true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.send(json);
        } catch (e) {}
    }

    function run() {
        var t = setTimeout(function () { send(data); }, 2500);
        try {
            fetch('https://ipapi.co/json/', { cache: 'no-store' })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (geo) {
                    clearTimeout(t);
                    if (geo && !geo.error) {
                        data.client_ip      = geo.ip || null;
                        data.client_city    = geo.city || null;
                        data.client_country = geo.country_name || null;
                    }
                    send(data);
                })
                .catch(function () {
                    clearTimeout(t);
                    send(data);
                });
        } catch (e) {
            clearTimeout(t);
            send(data);
        }
    }

    if (document.readyState === 'complete') {
        run();
    } else {
        window.addEventListener('load', run, { once: true });
    }
})();

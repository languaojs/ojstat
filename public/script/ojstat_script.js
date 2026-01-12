/**
 * OJStat – Open Journal Statistics
 * ----------------------------------------
 * Client-side tracking script for recording article page views
 * in Open Journal Systems (OJS).
 *
 * Author: Zainurrahman
 * Project: OJStat
 */

(function () {
    const ojstat_script = document.currentScript;
    if (!ojstat_script || !ojstat_script.src) return;
    const ojstat_url = new URL(ojstat_script.src);
    const ojstat_siteid = ojstat_url.searchParams.get('ojstatsiteid');
    const ojstat_segments = ojstat_url.pathname.split('/').filter(Boolean);
    const ojstat_basePath = ojstat_segments.length ? `/${ojstat_segments[0]}` : '';
    const ojstat_baseUrl = `${ojstat_url.origin}${ojstat_basePath}`;
    const ojstat_geoapi_url = 'https://ipapi.co/json/';
    const ojstat_api_url = `${ojstat_baseUrl}/ojstatapi`;
    const testVar = 'Test';

    let ojstatStartTime = null;
    let ojstatTotalTime = 0;

    function ojstatInit() {
        if (!localStorage.getItem('ojstatGeoData')) {
            ojstatSaveGeoData();
        }
    }

    function ojstatStartTimer() {
        ojstatStartTime = Date.now();
    }

    function ojstatStopTimer() {
        if (ojstatStartTime !== null) {
            ojstatTotalTime += Date.now() - ojstatStartTime;
            ojstatStartTime = null;
        }
    }

    async function ojstatSaveGeoData() {
        try {
            const response = await fetch(ojstat_geoapi_url, {
                method: 'GET',
            });
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            } else {
                const data = await response.json();
                const geoData = {
                    pv_ip: data.ip,
                    pv_country: data.country_name,
                    pv_countrycode: data.country_code,
                    pv_region: data.region,
                    pv_city: data.city,
                    pv_isp: data.org
                };
                localStorage.setItem('ojstatGeoData', JSON.stringify(geoData));
            }

        } catch (error) {
            console.error("OJStat Error:", error);
        }
    }

    function ojstatGetGeodata() {
        try {
            return JSON.parse(localStorage.getItem('ojstatGeoData'));
        } catch {
            return {}
        }
    }

    function ojstatGetPageTitle() {
        return document.title || "";
    }

    function ojstatGetBrowser() {
        const ua = navigator.userAgent;

        const browsers = [
            { name: "Edge", test: /Edg\// },
            { name: "Opera", test: /OPR\// },
            { name: "Vivaldi", test: /Vivaldi/ },
            { name: "Yandex", test: /YaBrowser/ },
            { name: "Chromium", test: /Chromium/ },
            { name: "Chrome", test: /Chrome/ },
            { name: "Firefox", test: /Firefox/ },
            { name: "Safari", test: /Safari/ },
            { name: "Internet Explorer", test: /MSIE|Trident/ },
            { name: "Tor", test: /TorBrowser/ },
            { name: "Brave", test: /Brave/ },
            { name: "PaleMoon", test: /PaleMoon/ },
            { name: "SeaMonkey", test: /SeaMonkey/ },
            { name: "UC Browser", test: /UCBrowser/ },
            { name: "Maxthon", test: /Maxthon/ },
            { name: "360 Browser", test: /Qihoo|360/ },
            { name: "Baidu", test: /Baidu/ }
        ];

        for (const browser of browsers) {
            if (browser.test.test(ua)) {
                return browser.name;
            }
        }

        return "Unknown";
    }

    function ojstatGetDevice() {
        const ua = navigator.userAgent || "";
        const uaData = navigator.userAgentData;

        if (uaData?.mobile === true) {
            return "Mobile";
        }

        if (/Tablet|iPad/i.test(ua)) {
            return "Tablet";
        }

        if (/Mobi|Android/i.test(ua)) {
            return "Mobile";
        }

        return "Desktop";
    }

    function ojstatGetOs() {
        const ua = navigator.userAgent || "";
        const uaData = navigator.userAgentData;

        if (uaData?.platform) {
            return uaData.platform;
        }

        if (/Windows NT/i.test(ua)) {
            return "Windows";
        }

        if (/Mac OS X/i.test(ua) && !/Mobile/i.test(ua)) {
            return "macOS";
        }

        if (/Android/i.test(ua)) {
            return "Android";
        }

        if (/iPhone|iPad|iPod/i.test(ua)) {
            return "iOS";
        }

        if (/CrOS/i.test(ua)) {
            return "Chrome OS";
        }

        if (/Linux/i.test(ua)) {
            return "Linux";
        }

        return "Unknown";
    }

    function ojstatGetReferrer() {
        const ref = document.referrer;
        if (!ref) {
            return "https://direct.access";
        }

        try {
            return new URL(ref).href;
        } catch {
            return "https://direct.access";
        }
    }

    function ojstatGetDate() {
        return new Date().toISOString().slice(0, 10);
    }

    function ojstatGetTime() {
        return new Date().toISOString().slice(11, 19);
    }

    let ojstatSent = false;

    function ojstatSendTrackData() {
        if (ojstatSent) return;
        ojstatSent = true;
        ojstatStopTimer();
        const geoData = ojstatGetGeodata();
        const duration = Math.max(0, Math.round(ojstatTotalTime / 1000));
        const ojstat_tracking_api_path = `${ojstat_api_url}/ojstat_record_track`;
        

        const data = {
            pv_siteid: ojstat_siteid,
            pv_pagetitle: ojstatGetPageTitle(),
            pv_ip: geoData.pv_ip,
            pv_country: geoData.pv_country,
            pv_countrycode: geoData.pv_countrycode,
            pv_date: ojstatGetDate(),
            pv_time: ojstatGetTime(),
            pv_region: geoData.pv_region,
            pv_city: geoData.pv_city,
            pv_browser: ojstatGetBrowser(),
            pv_ref: ojstatGetReferrer(),
            pv_os: ojstatGetOs(),
            pv_device: ojstatGetDevice(),
            pv_duration: duration,
            pv_isp: geoData.pv_isp,
            pv_path: window.location.pathname
        }

        navigator.sendBeacon(ojstat_tracking_api_path, JSON.stringify(data));
    }


    document.addEventListener("visibilitychange", () => {
        if (document.visibilityState === "hidden") {
            ojstatStopTimer();
        } else {
            ojstatStartTimer();
        }
    });

    if (document.visibilityState === "visible") {
        ojstatInit();
        ojstatStartTimer();
    }

    window.addEventListener("pagehide", ojstatSendTrackData);
    window.addEventListener("beforeunload", ojstatSendTrackData);

})();
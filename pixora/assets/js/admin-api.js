/**
 * admin-api.js — Admin Panel ↔ PHP Backend API Katmanı
 *
 * localStorage yerine veritabanını kullanır.
 * Geriye dönük uyumluluk: API çalışmazsa localStorage'a düşer.
 */
(function (win) {
  'use strict';

  var API_BASE = '../api/';

  var keyMap = {
    'adm-contact-v1':           'contact',
    'adm-nav-v1':               'navigation',
    'adm-footer-v1':            'footer',
    'adm-seo-v1':               'seo',
    'adm-services-v1':          'services',
    'adm-team-v1':              'team',
    'adm-blog-v2':              'blog',
    'px-admin-projects-v1':     'projects',
    'px-admin-indiesync-v1':    'indiesync',
    'adm-home-testimonials-v1': 'home_testimonials',
    'adm-home-blog-featured':   'home_blog_featured',
    'adm-home-v1':              'home',
    'adm-loader-v1':            'loader',
    'adm-about-v1':             'about'
  };

  function resolveKey(localStorageKey) {
    var parts = localStorageKey.split('::');
    var base  = parts[0];
    var lang  = parts[1] || (win.admLang ? win.admLang.getLang() : 'en');
    var sectionKey = keyMap[base] || base;
    return { sectionKey: sectionKey, lang: lang };
  }

  /**
   * Paralel POST istekleri sunucuda farklı sırada bitebilir; eski gövde yeni veriyi ezer
   * (TR/AR detay metinleri kayboluyormuş gibi görünür). Tüm section kayıtları tek sıraya alınır.
   */
  var sectionSaveChain = Promise.resolve();

  /**
   * Son saveSection hatası (Hata! sonrası konsol / isteğe bağlı UI için).
   */
  var lastSectionSaveError = '';

  /**
   * Veriyi API'den yükle.
   * Döndürür: Promise<object|null>
   * Veri geldiğinde admLang.loaderDone() çağrılarak dil geçiş loader'ı kapatılır.
   */
  function loadSection(localStorageKey) {
    var r = resolveKey(localStorageKey);
    var url = API_BASE + 'section.php?key=' + encodeURIComponent(r.sectionKey) + '&lang=' + r.lang;

    return fetch(url, { cache: 'no-store', credentials: 'same-origin' })
      .then(function (res) { return res.json(); })
      .then(function (json) {
        /* API yanıtı geldi → loader kapat */
        if (win.admLang && win.admLang.loaderDone) win.admLang.loaderDone();
        var d = json.data;
        if (json.ok && d !== null && d !== undefined && typeof d === 'object' && !Array.isArray(d)) {
          return d;
        }
        /* Satır yok veya bozuk yanıt: kayıtlı taslak varsa onu kullan */
        /* projects/indiesync: API satırı yokken LS yedeği başka dilden kalabilir — kullanma */
        if (json.ok && (d === null || d === undefined)) {
          if (r.sectionKey === 'projects' || r.sectionKey === 'indiesync') {
            return null;
          }
          var raw = localStorage.getItem(localStorageKey);
          try {
            var ls = JSON.parse(raw);
            if (ls && typeof ls === 'object' && !Array.isArray(ls)) return ls;
          } catch (e) { /* ignore */ }
        }
        return null;
      })
      .catch(function () {
        /* Hata durumunda da loader kapat */
        if (win.admLang && win.admLang.loaderDone) win.admLang.loaderDone();
        var raw = localStorage.getItem(localStorageKey);
        try { return JSON.parse(raw); } catch (e) { return null; }
      });
  }

  /**
   * Sadece sunucudan yükle — localStorage yedeği yok.
   * Çok dillere yeni proje eklerken TR anahtarında eski LS, API’den gelen boş satırı maskeliyordu.
   */
  function loadSectionFromServer(localStorageKey) {
    var r = resolveKey(localStorageKey);
    var url = API_BASE + 'section.php?key=' + encodeURIComponent(r.sectionKey) + '&lang=' + r.lang + '&_=' + Date.now();

    return fetch(url, { cache: 'no-store', credentials: 'same-origin' })
      .then(function (res) { return res.json(); })
      .then(function (json) {
        if (win.admLang && win.admLang.loaderDone) win.admLang.loaderDone();
        var d = json.data;
        if (json.ok && d !== null && d !== undefined && typeof d === 'object' && !Array.isArray(d)) {
          return d;
        }
        return null;
      })
      .catch(function () {
        if (win.admLang && win.admLang.loaderDone) win.admLang.loaderDone();
        return null;
      });
  }

  /**
   * Veriyi API'ye kaydet (sırayla; yalnızca sunucu ok:true dönerse localStorage güncellenir).
   * Döndürür: Promise<boolean>
   */
  function saveSection(localStorageKey, data) {
    var r = resolveKey(localStorageKey);
    lastSectionSaveError = '';

    /* ?lang= — PHP POST’ta gövde ayrışmazsa getLang() yedekleri için */
    var postUrl = API_BASE + 'section.php?lang=' + encodeURIComponent(r.lang);

    var task = sectionSaveChain.then(function () {
      return fetch(postUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json; charset=utf-8' },
        credentials: 'same-origin',
        cache: 'no-store',
        body: JSON.stringify({ key: r.sectionKey, lang: r.lang, data: data })
      })
        .then(function (res) {
          return res.text().then(function (text) {
            var json = null;
            try {
              json = text ? JSON.parse(text) : {};
            } catch (parseErr) {
              lastSectionSaveError = 'Sunucu JSON değil: ' + (text ? text.slice(0, 120) : 'boş yanıt');
              throw new Error(lastSectionSaveError);
            }
            if (!res.ok) {
              lastSectionSaveError = (json && json.error) ? String(json.error) : ('HTTP ' + res.status);
              throw new Error(lastSectionSaveError);
            }
            return json;
          });
        })
        .then(function (json) {
          if (json && json.ok === true) {
            try {
              /* API gövdesinde selectedId/ui yok; doğrudan yazmak LS’yi budayıp seçim/sekme kaybına yol açıyordu */
              var prev = {};
              try {
                var rawLs = localStorage.getItem(localStorageKey);
                if (rawLs) {
                  var parsed = JSON.parse(rawLs);
                  if (parsed && typeof parsed === 'object' && !Array.isArray(parsed)) prev = parsed;
                }
              } catch (ePrev) { /* ignore */ }
              var merged = Object.assign({}, prev, data);
              localStorage.setItem(localStorageKey, JSON.stringify(merged));
            } catch (lsErr) { /* ignore */ }
            return true;
          }
          lastSectionSaveError = (json && json.error) ? String(json.error) : 'Sunucu kaydı reddetti';
          return false;
        })
        .catch(function (err) {
          if (!lastSectionSaveError && err && err.message) {
            lastSectionSaveError = err.message;
          }
          console.warn('saveSection', r.sectionKey, r.lang, lastSectionSaveError || err);
          return false;
        });
    });

    sectionSaveChain = task.catch(function () { return undefined; });
    return task;
  }

  /**
   * Giriş kontrolü
   */
  function checkAuth() {
    return fetch(API_BASE + 'auth.php')
      .then(function (r) { return r.json(); })
      .then(function (j) { return j.loggedIn === true; })
      .catch(function () { return localStorage.getItem('adm-auth-v1') === '1'; });
  }

  /**
   * Giriş yap
   */
  function login(username, password) {
    return fetch(API_BASE + 'auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ username: username, password: password })
    })
    .then(function (r) { return r.json(); })
    .then(function (j) {
      if (j.ok) localStorage.setItem('adm-auth-v1', '1');
      return j;
    });
  }

  /**
   * Çıkış yap
   */
  function logout() {
    return fetch(API_BASE + 'auth.php', { method: 'DELETE' })
      .then(function () { localStorage.removeItem('adm-auth-v1'); })
      .catch(function () { localStorage.removeItem('adm-auth-v1'); });
  }

  win.admApi = {
    loadSection: loadSection,
    loadSectionFromServer: loadSectionFromServer,
    saveSection: saveSection,
    get lastSectionSaveError() { return lastSectionSaveError; },
    checkAuth: checkAuth,
    login: login,
    logout: logout,
    resolveKey: resolveKey
  };

})(window);
